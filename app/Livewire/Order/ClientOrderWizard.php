<?php

namespace App\Livewire\Order;

use App\Models\Booking;
use App\Models\JenisLayanan;
use App\Models\Klien;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Proyek;
use App\Models\UnitBisnis;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Pemesanan Layanan')]
class ClientOrderWizard extends Component
{
    public int $step = 1;

    // Step 1: Unit, Layanan, Paket
    public ?int $unit_id = null;
    public ?int $jenis_layanan_id = null;
    public ?int $paket_id = null;

    // Step 2 (Studio): Booking
    public string $tanggal_sesi = '';
    public string $jam_mulai = '';
    public string $jam_selesai = '';
    public string $lokasi_sesi = 'Studio Ciracas, Jakarta Timur';

    // Step 2 (Innovation): Kuantitas & Tenggat
    public string $kuantitas = '1';
    public string $tenggat_waktu = '';

    // Step 3: Data Klien & Brief
    public string $nama = '';
    public string $email = '';
    public string $nomor_telepon = '';
    public string $instagram = '';
    public string $lokasi = '';
    public string $catatan_brief = '';

    // Step 4 / Completion Summary
    public bool $orderCompleted = false;
    public string $createdKodeProyek = '';
    public string $createdNomorInvoice = '';
    public float $createdTotalHarga = 0;
    public float $createdJumlahDp = 0;

    public function mount(): void
    {
        $firstUnit = UnitBisnis::query()->orderBy('id')->first();
        if ($firstUnit) {
            $this->unit_id = $firstUnit->id;
        }
    }

    public function selectUnit(int $unitId): void
    {
        if ($this->unit_id !== $unitId) {
            $this->unit_id = $unitId;
            $this->jenis_layanan_id = null;
            $this->paket_id = null;
            $this->resetValidation();
        }
    }

    public function updatedUnitId(): void
    {
        $this->jenis_layanan_id = null;
        $this->paket_id = null;
        $this->resetValidation();
    }

    public function updatedJenisLayananId(): void
    {
        $this->paket_id = null;
        $this->resetValidation();
    }

    #[Computed]
    public function selectedUnit(): ?UnitBisnis
    {
        return $this->unit_id ? UnitBisnis::find($this->unit_id) : null;
    }

    #[Computed]
    public function selectedPaket(): ?Paket
    {
        return $this->paket_id
            ? Paket::with(['jenisLayanan.unitBisnis'])->find($this->paket_id)
            : null;
    }

    #[Computed]
    public function isStudio(): bool
    {
        $unit = $this->selectedUnit;

        return $unit ? str_contains(strtolower($unit->nama_unit), 'studio') : false;
    }

    #[Computed]
    public function calculatedTotal(): float
    {
        $paket = $this->selectedPaket;
        if (! $paket) {
            return 0;
        }

        $qty = $this->isStudio ? 1.0 : max(1.0, (float) $this->kuantitas);

        return round((float) $paket->harga_dasar * $qty, 2);
    }

    #[Computed]
    public function hasScheduleConflict(): bool
    {
        if (! $this->isStudio || ! $this->tanggal_sesi || ! $this->jam_mulai || ! $this->jam_selesai || ! trim($this->lokasi_sesi)) {
            return false;
        }

        if ($this->jam_selesai <= $this->jam_mulai) {
            return false;
        }

        return $this->checkBookingConflict(
            $this->tanggal_sesi,
            $this->jam_mulai,
            $this->jam_selesai,
            $this->lokasi_sesi
        );
    }

    protected function checkBookingConflict(string $tanggal, string $jamMulai, string $jamSelesai, string $lokasi): bool
    {
        return Booking::query()
            ->whereDate('tanggal_sesi', $tanggal)
            ->whereRaw('LOWER(TRIM(lokasi_sesi)) = ?', [strtolower(trim($lokasi))])
            ->where('status_kehadiran', '!=', 'batal')
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->exists();
    }

    public function nextStep(): void
    {
        $this->resetValidation();

        if ($this->step === 1) {
            $this->validate([
                'unit_id' => ['required', 'integer', 'exists:unit_bisnis,id'],
                'jenis_layanan_id' => ['required', 'integer', 'exists:jenis_layanan,id'],
                'paket_id' => ['required', 'integer', 'exists:paket,id'],
            ], [], [
                'unit_id' => 'unit bisnis',
                'jenis_layanan_id' => 'jenis layanan',
                'paket_id' => 'paket',
            ]);

            $this->step = 2;
            return;
        }

        if ($this->step === 2) {
            $this->validateStepTwo();
            $this->step = 3;
            return;
        }

        if ($this->step === 3) {
            $this->validateStepThree();
            $this->step = 4;
        }
    }

    public function previousStep(): void
    {
        $this->resetValidation();
        if ($this->step > 1) {
            $this->step--;
        }
    }

    protected function validateStepTwo(): void
    {
        if ($this->isStudio) {
            $this->validate([
                'tanggal_sesi' => ['required', 'date', 'after_or_equal:today'],
                'jam_mulai' => ['required', 'date_format:H:i'],
                'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
                'lokasi_sesi' => ['required', 'string', 'max:255'],
            ], [], [
                'tanggal_sesi' => 'tanggal sesi',
                'jam_mulai' => 'jam mulai',
                'jam_selesai' => 'jam selesai',
                'lokasi_sesi' => 'lokasi sesi',
            ]);

            if ($this->checkBookingConflict($this->tanggal_sesi, $this->jam_mulai, $this->jam_selesai, $this->lokasi_sesi)) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Jadwal bentrok dengan booking lain pada tanggal, jam, dan lokasi tersebut. Silakan pilih slot waktu lain.',
                ]);
            }
        } else {
            $this->validate([
                'kuantitas' => ['required', 'numeric', 'min:1'],
                'tenggat_waktu' => ['required', 'date', 'after_or_equal:today'],
            ], [], [
                'kuantitas' => 'kuantitas',
                'tenggat_waktu' => 'tenggat waktu',
            ]);
        }
    }

    protected function validateStepThree(): void
    {
        $this->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'instagram' => ['nullable', 'string', 'max:150'],
            'lokasi' => ['nullable', 'string'],
            'catatan_brief' => ['nullable', 'string'],
        ], [], [
            'nama' => 'nama lengkap',
            'email' => 'email',
            'nomor_telepon' => 'nomor telepon',
            'instagram' => 'instagram',
            'lokasi' => 'lokasi',
            'catatan_brief' => 'catatan brief',
        ]);
    }

    public function submitOrder(): void
    {
        $this->validate([
            'unit_id' => ['required', 'integer', 'exists:unit_bisnis,id'],
            'jenis_layanan_id' => ['required', 'integer', 'exists:jenis_layanan,id'],
            'paket_id' => ['required', 'integer', 'exists:paket,id'],
        ]);

        $this->validateStepTwo();
        $this->validateStepThree();

        $paket = Paket::with(['jenisLayanan.unitBisnis'])->findOrFail($this->paket_id);
        $isStudio = str_contains(strtolower($paket->jenisLayanan->unitBisnis->nama_unit), 'studio');
        $kuantitas = $isStudio ? 1.00 : round((float) $this->kuantitas, 2);
        $totalHarga = round((float) $paket->harga_dasar * $kuantitas, 2);
        $jumlahDp = round($totalHarga * 0.5, 2);

        $result = DB::transaction(function () use ($paket, $isStudio, $kuantitas, $totalHarga, $jumlahDp) {
            $normalizedEmail = strtolower(trim($this->email));

            $klien = Klien::query()
                ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
                ->first();

            $klienData = [
                'nama' => trim($this->nama),
                'email' => $normalizedEmail,
                'nomor_telepon' => trim($this->nomor_telepon),
                'instagram' => $this->instagram ? trim($this->instagram) : null,
                'lokasi' => $this->lokasi ? trim($this->lokasi) : null,
            ];

            if ($klien) {
                $klien->update($klienData);
            } else {
                $klien = Klien::create($klienData);
            }

            $kodeProyek = 'PRJ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
            while (Proyek::where('kode_proyek', $kodeProyek)->exists()) {
                $kodeProyek = 'PRJ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
            }

            $judulProyek = Str::limit("{$paket->jenisLayanan->nama} - {$klien->nama}", 150, '');

            $proyek = Proyek::create([
                'kode_proyek' => $kodeProyek,
                'klien_id' => $klien->id,
                'paket_id' => $paket->id,
                'judul_proyek' => $judulProyek,
                'kuantitas' => $kuantitas,
                'total_harga' => $totalHarga,
                'maks_revisi' => $isStudio ? 0 : 3,
                'status' => 'pending',
                'tenggat_waktu' => $isStudio ? null : $this->tenggat_waktu,
                'catatan_brief' => $this->catatan_brief ? trim($this->catatan_brief) : null,
            ]);

            if ($isStudio) {
                Booking::create([
                    'proyek_id' => $proyek->id,
                    'tanggal_sesi' => $this->tanggal_sesi,
                    'jam_mulai' => $this->jam_mulai,
                    'jam_selesai' => $this->jam_selesai,
                    'lokasi_sesi' => trim($this->lokasi_sesi),
                    'status_kehadiran' => 'dijadwalkan',
                ]);
            }

            $nomorInvoice = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
            while (Pembayaran::where('nomor_invoice', $nomorInvoice)->exists()) {
                $nomorInvoice = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
            }

            Pembayaran::create([
                'proyek_id' => $proyek->id,
                'nomor_invoice' => $nomorInvoice,
                'jenis_pembayaran' => 'dp',
                'jumlah' => $jumlahDp,
                'status_pembayaran' => 'belum_bayar',
                'catatan' => 'Tagihan DP 50% otomatis dari pemesanan publik.',
            ]);

            return [
                'kode_proyek' => $kodeProyek,
                'nomor_invoice' => $nomorInvoice,
                'total_harga' => $totalHarga,
                'jumlah_dp' => $jumlahDp,
            ];
        });

        $this->createdKodeProyek = $result['kode_proyek'];
        $this->createdNomorInvoice = $result['nomor_invoice'];
        $this->createdTotalHarga = $result['total_harga'];
        $this->createdJumlahDp = $result['jumlah_dp'];
        $this->orderCompleted = true;
    }

    public function render()
    {
        $units = UnitBisnis::query()->orderBy('id')->get();

        $layananList = $this->unit_id
            ? JenisLayanan::query()->where('unit_id', $this->unit_id)->orderBy('nama')->get()
            : collect();

        $paketList = $this->jenis_layanan_id
            ? Paket::query()->with('jenisLayanan')->where('jenis_layanan_id', $this->jenis_layanan_id)->orderBy('harga_dasar')->get()
            : collect();

        return view('livewire.order.client-order-wizard', [
            'units' => $units,
            'layananList' => $layananList,
            'paketList' => $paketList,
        ]);
    }
}
