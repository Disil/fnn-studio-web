<?php

namespace App\Livewire\Pembayaran;

use App\Models\Pembayaran;
use App\Models\Proyek;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Manajemen Pembayaran')]
class PembayaranIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filterStatus = '';

    public string $filterJenis = '';

    // Modal Tambah Termin
    public bool $showCreateModal = false;

    public string $proyek_id = '';

    public string $jenis_pembayaran = 'termin';

    public string $jumlah = '';

    public string $metode_pembayaran = 'transfer_bank';

    public string $catatan = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingFilterJenis(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->authorize('create', Pembayaran::class);
        $this->resetValidation();
        $this->reset(['proyek_id', 'jumlah', 'catatan']);
        $this->jenis_pembayaran = 'termin';
        $this->metode_pembayaran = 'transfer_bank';
        $this->showCreateModal = true;
    }

    public function savePayment(): void
    {
        $this->authorize('create', Pembayaran::class);

        $validated = $this->validate([
            'proyek_id' => ['required', 'integer', 'exists:proyek,id'],
            'jenis_pembayaran' => ['required', Rule::in(['dp', 'termin', 'pelunasan'])],
            'jumlah' => ['required', 'numeric', 'min:1'],
            'metode_pembayaran' => ['required', Rule::in(['transfer_bank', 'qris', 'tunai'])],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [], [
            'proyek_id' => 'proyek',
            'jenis_pembayaran' => 'jenis pembayaran',
            'jumlah' => 'jumlah',
            'metode_pembayaran' => 'metode pembayaran',
        ]);

        $invoice = 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

        Pembayaran::create([
            'proyek_id' => (int) $validated['proyek_id'],
            'nomor_invoice' => $invoice,
            'jenis_pembayaran' => $validated['jenis_pembayaran'],
            'jumlah' => $validated['jumlah'],
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status_pembayaran' => 'belum_bayar',
            'catatan' => $validated['catatan'] ?: null,
        ]);

        $this->showCreateModal = false;
        session()->flash('success', "Tagihan termin ({$invoice}) berhasil dibuat.");
    }

    public function verifyPayment(int $id): void
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $this->authorize('verify', $pembayaran);

        if (! in_array($pembayaran->status_pembayaran, ['belum_bayar', 'menunggu_verifikasi'], true)) {
            $this->addError('payment', 'Hanya pembayaran yang menunggu verifikasi yang dapat ditandai lunas.');

            return;
        }

        $pembayaran->update([
            'status_pembayaran' => 'lunas',
            'tanggal_bayar' => now(),
        ]);

        session()->flash('success', "Pembayaran {$pembayaran->nomor_invoice} berhasil diverifikasi LUNAS.");
    }

    public function render()
    {
        $pembayarans = Pembayaran::query()
            ->with(['proyek.klien'])
            ->when($this->filterStatus !== '', fn ($q) => $q->where('status_pembayaran', $this->filterStatus))
            ->when($this->filterJenis !== '', fn ($q) => $q->where('jenis_pembayaran', $this->filterJenis))
            ->when(trim($this->search) !== '', function ($query) {
                $term = '%'.trim($this->search).'%';
                $query->where(function ($q) use ($term) {
                    $q->where('nomor_invoice', 'ilike', $term)
                        ->orWhereHas('proyek', function ($pq) use ($term) {
                            $pq->where('kode_proyek', 'ilike', $term)
                                ->orWhere('judul_proyek', 'ilike', $term)
                                ->orWhereHas('klien', fn ($kq) => $kq->where('nama', 'ilike', $term));
                        });
                });
            })
            ->latest()
            ->paginate(12);

        $proyeks = Proyek::with('klien')
            ->whereNotIn('status', ['dibatalkan'])
            ->orderByDesc('created_at')
            ->get();

        return view('livewire.pembayaran.pembayaran-index', [
            'pembayarans' => $pembayarans,
            'proyeks' => $proyeks,
        ]);
    }
}
