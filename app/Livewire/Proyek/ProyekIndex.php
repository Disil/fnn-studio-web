<?php

namespace App\Livewire\Proyek;

use App\Models\Proyek;
use App\Models\UnitBisnis;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Manajemen Proyek')]
class ProyekIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterUnit = '';
    public string $filterStatus = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterUnit(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'filterUnit', 'filterStatus']);
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();

        $proyeks = Proyek::query()
            ->visibleTo($user)
            ->with([
                'klien',
                'paket.jenisLayanan.unitBisnis',
                'assignedUser',
                'booking',
            ])
            ->withCount('revisi')
            ->when($this->filterUnit !== '', function ($query) {
                $unitId = (int) $this->filterUnit;
                $query->whereHas('paket.jenisLayanan', function ($q) use ($unitId) {
                    $q->where('unit_id', $unitId);
                });
            })
            ->when($this->filterStatus !== '', function ($query) {
                $query->where('status', $this->filterStatus);
            })
            ->when(trim($this->search) !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where(function ($q) use ($term) {
                    $q->where('kode_proyek', 'ilike', $term)
                        ->orWhere('judul_proyek', 'ilike', $term)
                        ->orWhereHas('klien', function ($kq) use ($term) {
                            $kq->where('nama', 'ilike', $term);
                        });
                });
            })
            ->latest()
            ->paginate(10);

        $units = UnitBisnis::orderBy('id')->get();

        return view('livewire.proyek.proyek-index', [
            'proyeks' => $proyeks,
            'units' => $units,
            'isFreelance' => $user->isFreelance(),
        ]);
    }
}
