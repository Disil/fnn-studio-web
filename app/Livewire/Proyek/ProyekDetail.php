<?php

namespace App\Livewire\Proyek;

use App\Models\Booking;
use App\Models\Pembayaran;
use App\Models\Proyek;
use App\Models\Revisi;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Detail Proyek')]
class ProyekDetail extends Component
{
    public Proyek $proyek;

    // Assignment & Project Status
    public string $assigned_user_id = '';

    public string $status = '';

    // Studio Booking Workflow
    public string $status_kehadiran = 'dijadwalkan';

    public string $tanggal_sesi = '';

    public string $jam_mulai = '';

    public string $jam_selesai = '';

    public string $lokasi_sesi = 'Studio Ciracas, Jakarta Timur';

    public string $catatan_booking = '';

    // Innovation Revision Workflow
    public string $tautan_preview = '';

    public array $reviewNotes = [];

    // Payment Manager
    public string $jenis_pembayaran = 'termin';

    public string $jumlah_pembayaran = '';

    public string $metode_pembayaran = 'transfer_bank';

    public string $catatan_pembayaran = '';

    public function mount(Proyek $proyek): void
    {
        $this->authorize('view', $proyek);

        $this->proyek = $proyek;
        $this->syncStateFromModel();
    }

    protected function syncStateFromModel(): void
    {
        $this->proyek->refresh();
        $this->proyek->load([
            'klien',
            'paket.jenisLayanan.unitBisnis',
            'assignedUser',
            'booking',
            'revisi.submitter',
            'pembayaran',
        ]);

        $this->assigned_user_id = $this->proyek->assigned_user_id
            ? (string) $this->proyek->assigned_user_id
            : '';
        $this->status = $this->proyek->status;

        if ($this->proyek->booking) {
            $booking = $this->proyek->booking;
            $this->status_kehadiran = $booking->status_kehadiran;
            $this->tanggal_sesi = $booking->tanggal_sesi->format('Y-m-d');
            $this->jam_mulai = substr($booking->jam_mulai, 0, 5);
            $this->jam_selesai = substr($booking->jam_selesai, 0, 5);
            $this->lokasi_sesi = $booking->lokasi_sesi;
            $this->catatan_booking = $booking->catatan_booking ?? '';
        }
    }

    public function updateProjectAssignment(): void
    {
        $user = auth()->user();

        if (! $user->isOwner() && ! $user->isStaff()) {
            abort(403, 'Hanya owner atau staff yang dapat mengubah penugasan kru.');
        }

        $validated = $this->validate([
            'assigned_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'status' => ['required', Rule::in(['pending', 'terjadwal', 'in_progress', 'revisi', 'selesai', 'dibatalkan'])],
        ]);

        $targetUserId = $validated['assigned_user_id'] ? (int) $validated['assigned_user_id'] : null;

        // Validasi lapis pertama: pastikan user aktif (jika memilih kru baru)
        if ($targetUserId !== null && $targetUserId !== $this->proyek->assigned_user_id) {
            $isAvailable = User::availableForAssignment()->where('id', $targetUserId)->exists();
            if (! $isAvailable) {
                $this->addError('assigned_user_id', 'Kru yang dipilih tidak aktif atau sedang memegang proyek aktif (in_progress/revisi).');

                return;
            }
        }

        try {
            $this->proyek->update([
                'assigned_user_id' => $targetUserId,
                'status' => $validated['status'],
            ]);

            $this->syncStateFromModel();
            session()->flash('success', 'Penugasan kru dan status proyek berhasil diperbarui.');
        } catch (UniqueConstraintViolationException) {
            $this->addError('assigned_user_id', 'Penugasan ditolak: kru ini sudah memegang 1 proyek aktif (in_progress atau revisi). Selesaikan proyek tersebut terlebih dahulu.');
        } catch (QueryException $e) {
            if ($e->getCode() === '23505') {
                $this->addError('assigned_user_id', 'Penugasan ditolak: kru ini sudah memegang 1 proyek aktif (in_progress atau revisi). Selesaikan proyek tersebut terlebih dahulu.');

                return;
            }
            throw $e;
        }
    }

    public function startMyTask(): void
    {
        $this->authorize('update', $this->proyek);

        try {
            $this->proyek->update(['status' => 'in_progress']);
            $this->syncStateFromModel();
            session()->flash('success', 'Status proyek diperbarui menjadi In Progress.');
        } catch (UniqueConstraintViolationException) {
            session()->flash('error', 'Anda masih memiliki proyek aktif lain (in_progress/revisi).');
        }
    }

    public function updateBooking(): void
    {
        $user = auth()->user();
        if (! $user->isOwner() && ! $user->isStaff()) {
            abort(403);
        }
        $this->authorize('update', $this->proyek);

        $validated = $this->validate([
            'status_kehadiran' => ['required', Rule::in(['dijadwalkan', 'berlangsung', 'hadir', 'reschedule', 'batal'])],
            'tanggal_sesi' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'lokasi_sesi' => ['required', 'string', 'max:255'],
            'catatan_booking' => ['nullable', 'string'],
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
        ]);

        // Cek bentrok jadwal jika status kehadiran bukan 'batal'
        if ($validated['status_kehadiran'] !== 'batal') {
            $conflict = Booking::query()
                ->when($this->proyek->booking, fn ($q) => $q->where('id', '!=', $this->proyek->booking->id))
                ->whereDate('tanggal_sesi', $validated['tanggal_sesi'])
                ->where('status_kehadiran', '!=', 'batal')
                ->where('jam_mulai', '<', $validated['jam_selesai'].':00')
                ->where('jam_selesai', '>', $validated['jam_mulai'].':00')
                ->exists();

            if ($conflict) {
                $this->addError('jam_mulai', 'Slot jadwal pada tanggal dan jam tersebut sudah terisi oleh booking lain.');

                return;
            }
        }

        Booking::updateOrCreate(
            ['proyek_id' => $this->proyek->id],
            [
                'tanggal_sesi' => $validated['tanggal_sesi'],
                'jam_mulai' => $validated['jam_mulai'],
                'jam_selesai' => $validated['jam_selesai'],
                'lokasi_sesi' => $validated['lokasi_sesi'],
                'status_kehadiran' => $validated['status_kehadiran'],
                'catatan_booking' => $validated['catatan_booking'] ?: null,
            ]
        );

        $this->syncStateFromModel();
        session()->flash('success', 'Jadwal booking studio berhasil diperbarui.');
    }

    public function submitDraftRevision(): void
    {
        $this->authorize('update', $this->proyek);

        $validated = $this->validate([
            'tautan_preview' => ['required', 'string', 'max:1000'],
        ], [], [
            'tautan_preview' => 'tautan preview',
        ]);

        $nextRevisiKe = ((int) ($this->proyek->revisi()->max('revisi_ke') ?? 0)) + 1;

        if ($this->proyek->maks_revisi > 0 && $nextRevisiKe > $this->proyek->maks_revisi) {
            $this->addError('tautan_preview', "Batas maksimal revisi ({$this->proyek->maks_revisi}x) untuk proyek ini telah tercapai.");

            return;
        }

        Revisi::create([
            'proyek_id' => $this->proyek->id,
            'revisi_ke' => $nextRevisiKe,
            'tautan_preview' => trim($validated['tautan_preview']),
            'status_revisi' => 'menunggu_review',
            'submitted_by' => auth()->id(),
        ]);

        $this->tautan_preview = '';
        $this->syncStateFromModel();
        session()->flash('success', "Draft revisi ke-{$nextRevisiKe} berhasil diunggah.");
    }

    public function reviewRevision(int $revisiId, string $decision): void
    {
        $user = auth()->user();
        if (! $user->isOwner() && ! $user->isStaff()) {
            abort(403, 'Hanya owner atau staff yang dapat mereview revisi.');
        }

        if (! in_array($decision, ['perlu_perbaikan', 'disetujui'], true)) {
            return;
        }

        $revisi = Revisi::where('proyek_id', $this->proyek->id)->findOrFail($revisiId);
        $note = trim((string) ($this->reviewNotes[$revisiId] ?? ''));

        try {
            DB::transaction(function () use ($revisi, $decision, $note) {
                $revisi->update([
                    'status_revisi' => $decision,
                    'catatan_klien' => $note !== '' ? $note : $revisi->catatan_klien,
                    'reviewed_at' => now(),
                ]);

                if ($decision === 'disetujui') {
                    $this->proyek->update(['status' => 'selesai']);
                } elseif ($decision === 'perlu_perbaikan' && $revisi->revisi_ke <= $this->proyek->maks_revisi) {
                    $this->proyek->update(['status' => 'revisi']);
                }
            });

            unset($this->reviewNotes[$revisiId]);
            $this->syncStateFromModel();

            $msg = $decision === 'disetujui'
                ? 'Revisi disetujui. Status proyek otomatis berubah menjadi Selesai.'
                : 'Revisi ditandai Perlu Perbaikan. Status proyek diperbarui.';
            session()->flash('success', $msg);
        } catch (UniqueConstraintViolationException) {
            session()->flash('error', 'Gagal mengubah status proyek ke revisi karena kru yang ditugaskan sedang memegang proyek aktif lain.');
        }
    }

    public function addPayment(): void
    {
        $this->authorize('create', Pembayaran::class);

        $validated = $this->validate([
            'jenis_pembayaran' => ['required', Rule::in(['dp', 'termin', 'pelunasan'])],
            'jumlah_pembayaran' => ['required', 'numeric', 'min:1'],
            'metode_pembayaran' => ['required', Rule::in(['transfer_bank', 'qris', 'tunai'])],
            'catatan_pembayaran' => ['nullable', 'string', 'max:500'],
        ], [], [
            'jenis_pembayaran' => 'jenis pembayaran',
            'jumlah_pembayaran' => 'jumlah pembayaran',
            'metode_pembayaran' => 'metode pembayaran',
        ]);

        $invoice = 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

        Pembayaran::create([
            'proyek_id' => $this->proyek->id,
            'nomor_invoice' => $invoice,
            'jenis_pembayaran' => $validated['jenis_pembayaran'],
            'jumlah' => $validated['jumlah_pembayaran'],
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status_pembayaran' => 'belum_bayar',
            'catatan' => $validated['catatan_pembayaran'] ?: null,
        ]);

        $this->jumlah_pembayaran = '';
        $this->catatan_pembayaran = '';
        $this->syncStateFromModel();
        session()->flash('success', "Termin pembayaran ({$invoice}) berhasil ditambahkan.");
    }

    public function verifyPayment(int $pembayaranId): void
    {
        $pembayaran = Pembayaran::where('proyek_id', $this->proyek->id)->findOrFail($pembayaranId);
        $this->authorize('verify', $pembayaran);

        $pembayaran->update([
            'status_pembayaran' => 'lunas',
            'tanggal_bayar' => now(),
        ]);

        $this->syncStateFromModel();
        session()->flash('success', "Pembayaran {$pembayaran->nomor_invoice} berhasil diverifikasi LUNAS.");
    }

    public function render()
    {
        $user = auth()->user();
        $canManage = $user->isOwner() || $user->isStaff();

        $availableCrew = User::availableForAssignment()
            ->orderBy('nama')
            ->get();

        // Sertakan kru yang saat ini sedang ditugaskan ke proyek ini agar dropdown tidak kehilangan opsi terpilih
        if ($this->proyek->assignedUser && ! $availableCrew->contains('id', $this->proyek->assigned_user_id)) {
            $availableCrew->prepend($this->proyek->assignedUser);
        }

        $totalLunas = $this->proyek->totalLunas();
        $sisaTagihan = $this->proyek->sisaTagihan();

        return view('livewire.proyek.proyek-detail', [
            'canManage' => $canManage,
            'isStudio' => $this->proyek->isStudio(),
            'isInnovation' => $this->proyek->isInnovation(),
            'availableCrew' => $availableCrew,
            'totalLunas' => $totalLunas,
            'sisaTagihan' => $sisaTagihan,
        ]);
    }
}
