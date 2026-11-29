<?php

namespace App\Livewire\Katalog;

use App\Models\JenisLayanan;
use App\Models\Paket;
use App\Models\UnitBisnis;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Katalog Layanan')]
class KatalogIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterUnitId = '';
    public string $filterSatuan = '';

    // Modal Paket
    public bool $showPaketModal = false;
    public ?int $editingPaketId = null;
    public string $paketJenisLayananId = '';
    public string $paketHargaDasar = '';
    public string $paketSatuan = 'paket';
    public string $paketDeskripsi = '';

    // Modal Jenis Layanan
    public bool $showLayananModal = false;
    public ?int $editingLayananId = null;
    public string $layananUnitId = '';
    public string $layananKode = '';
    public string $layananNama = '';

    // Modal Unit Bisnis
    public bool $showUnitModal = false;
    public ?int $editingUnitId = null;
    public string $unitNama = '';
    public string $unitLokasi = '';

    // Modal Konfirmasi Hapus
    public bool $showDeleteModal = false;
    public string $deleteType = ''; // 'paket' | 'layanan' | 'unit'
    public ?int $deleteId = null;
    public string $deleteLabel = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterUnitId(): void
    {
        $this->resetPage();
    }

    public function updatingFilterSatuan(): void
    {
        $this->resetPage();
    }

    // =========================================================================
    // CRUD UNIT BISNIS
    // =========================================================================

    public function openUnitModal(?int $id = null): void
    {
        $this->resetValidation();

        if ($id) {
            $unit = UnitBisnis::findOrFail($id);
            $this->editingUnitId = $unit->id;
            $this->unitNama = $unit->nama_unit;
            $this->unitLokasi = $unit->lokasi ?? '';
        } else {
            $this->editingUnitId = null;
            $this->unitNama = '';
            $this->unitLokasi = '';
        }

        $this->showUnitModal = true;
    }

    public function saveUnit(): void
    {
        $validated = $this->validate([
            'unitNama' => ['required', 'string', 'max:100'],
            'unitLokasi' => ['nullable', 'string', 'max:255'],
        ], [], [
            'unitNama' => 'nama unit',
            'unitLokasi' => 'lokasi',
        ]);

        if ($this->editingUnitId) {
            UnitBisnis::findOrFail($this->editingUnitId)->update([
                'nama_unit' => $validated['unitNama'],
                'lokasi' => $validated['unitLokasi'] ?: null,
            ]);
            session()->flash('success', 'Unit bisnis berhasil diperbarui.');
        } else {
            UnitBisnis::create([
                'nama_unit' => $validated['unitNama'],
                'lokasi' => $validated['unitLokasi'] ?: null,
            ]);
            session()->flash('success', 'Unit bisnis baru berhasil ditambahkan.');
        }

        $this->showUnitModal = false;
    }

    // =========================================================================
    // CRUD JENIS LAYANAN
    // =========================================================================

    public function openLayananModal(?int $id = null): void
    {
        $this->resetValidation();

        if ($id) {
            $layanan = JenisLayanan::findOrFail($id);
            $this->editingLayananId = $layanan->id;
            $this->layananUnitId = (string) $layanan->unit_id;
            $this->layananKode = $layanan->kode;
            $this->layananNama = $layanan->nama;
        } else {
            $this->editingLayananId = null;
            $this->layananUnitId = (string) (UnitBisnis::query()->value('id') ?? '');
            $this->layananKode = '';
            $this->layananNama = '';
        }

        $this->showLayananModal = true;
    }

    public function saveLayanan(): void
    {
        $validated = $this->validate([
            'layananUnitId' => ['required', 'integer', 'exists:unit_bisnis,id'],
            'layananKode' => ['required', 'string', 'max:50'],
            'layananNama' => ['required', 'string', 'max:100'],
        ], [], [
            'layananUnitId' => 'unit bisnis',
            'layananKode' => 'kode layanan',
            'layananNama' => 'nama layanan',
        ]);

        if ($this->editingLayananId) {
            JenisLayanan::findOrFail($this->editingLayananId)->update([
                'unit_id' => (int) $validated['layananUnitId'],
                'kode' => strtoupper(trim($validated['layananKode'])),
                'nama' => $validated['layananNama'],
            ]);
            session()->flash('success', 'Jenis layanan berhasil diperbarui.');
        } else {
            JenisLayanan::create([
                'unit_id' => (int) $validated['layananUnitId'],
                'kode' => strtoupper(trim($validated['layananKode'])),
                'nama' => $validated['layananNama'],
            ]);
            session()->flash('success', 'Jenis layanan baru berhasil ditambahkan.');
        }

        $this->showLayananModal = false;
    }

    // =========================================================================
    // CRUD PAKET
    // =========================================================================

    public function openPaketModal(?int $id = null): void
    {
        $this->resetValidation();

        if ($id) {
            $paket = Paket::findOrFail($id);
            $this->editingPaketId = $paket->id;
            $this->paketJenisLayananId = (string) $paket->jenis_layanan_id;
            $this->paketHargaDasar = (string) (float) $paket->harga_dasar;
            $this->paketSatuan = $paket->satuan ?? 'paket';
            $this->paketDeskripsi = $paket->deskripsi ?? '';
        } else {
            $this->editingPaketId = null;
            $this->paketJenisLayananId = (string) (JenisLayanan::query()->value('id') ?? '');
            $this->paketHargaDasar = '';
            $this->paketSatuan = 'paket';
            $this->paketDeskripsi = '';
        }

        $this->showPaketModal = true;
    }

    public function savePaket(): void
    {
        $validated = $this->validate([
            'paketJenisLayananId' => ['required', 'integer', 'exists:jenis_layanan,id'],
            'paketHargaDasar' => ['required', 'numeric', 'gt:0'],
            'paketSatuan' => ['required', Rule::in(['paket', 'menit', 'modul'])],
            'paketDeskripsi' => ['nullable', 'string'],
        ], [], [
            'paketJenisLayananId' => 'jenis layanan',
            'paketHargaDasar' => 'harga dasar',
            'paketSatuan' => 'satuan',
            'paketDeskripsi' => 'deskripsi',
        ]);

        if ($this->editingPaketId) {
            Paket::findOrFail($this->editingPaketId)->update([
                'jenis_layanan_id' => (int) $validated['paketJenisLayananId'],
                'harga_dasar' => $validated['paketHargaDasar'],
                'satuan' => $validated['paketSatuan'],
                'deskripsi' => $validated['paketDeskripsi'] ?: null,
            ]);
            session()->flash('success', 'Paket layanan berhasil diperbarui.');
        } else {
            Paket::create([
                'jenis_layanan_id' => (int) $validated['paketJenisLayananId'],
                'harga_dasar' => $validated['paketHargaDasar'],
                'satuan' => $validated['paketSatuan'],
                'deskripsi' => $validated['paketDeskripsi'] ?: null,
            ]);
            session()->flash('success', 'Paket layanan baru berhasil ditambahkan.');
        }

        $this->showPaketModal = false;
    }

    // =========================================================================
    // KONFIRMASI & EKSEKUSI DELETE
    // =========================================================================

    public function confirmDelete(string $type, int $id, string $label): void
    {
        $this->deleteType = $type;
        $this->deleteId = $id;
        $this->deleteLabel = $label;
        $this->showDeleteModal = true;
    }

    public function executeDelete(): void
    {
        if (! $this->deleteId || ! in_array($this->deleteType, ['paket', 'layanan', 'unit'], true)) {
            $this->showDeleteModal = false;
            return;
        }

        try {
            if ($this->deleteType === 'paket') {
                Paket::findOrFail($this->deleteId)->delete();
                session()->flash('success', 'Paket layanan berhasil dihapus.');
            } elseif ($this->deleteType === 'layanan') {
                JenisLayanan::findOrFail($this->deleteId)->delete();
                session()->flash('success', 'Jenis layanan berhasil dihapus.');
            } elseif ($this->deleteType === 'unit') {
                UnitBisnis::findOrFail($this->deleteId)->delete();
                session()->flash('success', 'Unit bisnis berhasil dihapus.');
            }
        } catch (QueryException) {
            session()->flash('error', 'Data tidak dapat dihapus karena masih digunakan oleh data lain (ON DELETE RESTRICT).');
        }

        $this->showDeleteModal = false;
        $this->deleteId = null;
        $this->deleteType = '';
        $this->deleteLabel = '';
    }

    public function render()
    {
        $units = UnitBisnis::query()
            ->withCount('jenisLayanan')
            ->orderBy('id')
            ->get();

        $jenisLayananList = JenisLayanan::query()
            ->with('unitBisnis')
            ->withCount('paket')
            ->when($this->filterUnitId !== '', fn ($q) => $q->where('unit_id', (int) $this->filterUnitId))
            ->orderBy('unit_id')
            ->orderBy('nama')
            ->get();

        $pakets = Paket::query()
            ->with(['jenisLayanan.unitBisnis'])
            ->when($this->filterUnitId !== '', function ($q) {
                $q->whereHas('jenisLayanan', fn ($sub) => $sub->where('unit_id', (int) $this->filterUnitId));
            })
            ->when($this->filterSatuan !== '', fn ($q) => $q->where('satuan', $this->filterSatuan))
            ->when($this->search !== '', function ($q) {
                $term = '%' . trim($this->search) . '%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('deskripsi', 'ilike', $term)
                        ->orWhereHas('jenisLayanan', function ($layananQ) use ($term) {
                            $layananQ->where('nama', 'ilike', $term)
                                ->orWhere('kode', 'ilike', $term);
                        });
                });
            })
            ->latest('id')
            ->paginate(10);

        return view('livewire.katalog.katalog-index', [
            'units' => $units,
            'jenisLayananList' => $jenisLayananList,
            'allJenisLayanan' => JenisLayanan::with('unitBisnis')->orderBy('nama')->get(),
            'pakets' => $pakets,
        ]);
    }
}
