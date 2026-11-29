<?php

namespace App\Livewire\Booking;

use App\Models\Booking;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Jadwal Booking Studio')]
class BookingIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $bookings = Booking::query()
            ->with(['proyek.klien', 'proyek.paket.jenisLayanan'])
            ->when($this->filterStatus !== '', fn ($q) => $q->where('status_kehadiran', $this->filterStatus))
            ->when(trim($this->search) !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->whereHas('proyek', function ($pq) use ($term) {
                    $pq->where('kode_proyek', 'ilike', $term)
                        ->orWhere('judul_proyek', 'ilike', $term)
                        ->orWhereHas('klien', fn ($kq) => $kq->where('nama', 'ilike', $term));
                });
            })
            ->orderBy('tanggal_sesi')
            ->orderBy('jam_mulai')
            ->paginate(12);

        return view('livewire.booking.booking-index', [
            'bookings' => $bookings,
        ]);
    }
}
