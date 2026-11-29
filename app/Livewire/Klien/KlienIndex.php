<?php

namespace App\Livewire\Klien;

use App\Models\Klien;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Data Klien')]
class KlienIndex extends Component
{
    use WithPagination;

    public string $search = '';

    // Form Modal
    public bool $showFormModal = false;
    public ?int $editingId = null;
    public string $nama = '';
    public string $email = '';
    public string $nomor_telepon = '';
    public string $instagram = '';
    public string $lokasi = '';
    public string $catatan = '';

    // Delete Modal
    public bool $showDeleteModal = false;
    public ?int $deletingId = null;
    public string $deletingName = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->nama = '';
        $this->email = '';
        $this->nomor_telepon = '';
        $this->instagram = '';
        $this->lokasi = '';
        $this->catatan = '';
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetValidation();
        $klien = Klien::findOrFail($id);

        $this->editingId = $klien->id;
        $this->nama = $klien->nama;
        $this->email = $klien->email;
        $this->nomor_telepon = $klien->nomor_telepon ?? '';
        $this->instagram = $klien->instagram ?? '';
        $this->lokasi = $klien->lokasi ?? '';
        $this->catatan = $klien->catatan ?? '';
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('klien', 'email')->ignore($this->editingId),
            ],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'instagram' => ['nullable', 'string', 'max:150'],
            'lokasi' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string'],
        ], [], [
            'nama' => 'nama klien',
            'email' => 'email',
            'nomor_telepon' => 'nomor telepon',
            'instagram' => 'instagram',
            'lokasi' => 'lokasi',
            'catatan' => 'catatan',
        ]);

        $payload = [
            'nama' => trim($validated['nama']),
            'email' => strtolower(trim($validated['email'])),
            'nomor_telepon' => $validated['nomor_telepon'] ?: null,
            'instagram' => $validated['instagram'] ?: null,
            'lokasi' => $validated['lokasi'] ?: null,
            'catatan' => $validated['catatan'] ?: null,
        ];

        if ($this->editingId) {
            Klien::findOrFail($this->editingId)->update($payload);
            session()->flash('success', 'Data klien berhasil diperbarui.');
        } else {
            Klien::create($payload);
            session()->flash('success', 'Klien baru berhasil ditambahkan.');
        }

        $this->showFormModal = false;
    }

    public function confirmDelete(int $id): void
    {
        $klien = Klien::findOrFail($id);
        $this->deletingId = $klien->id;
        $this->deletingName = $klien->nama;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        if (! $this->deletingId) {
            $this->showDeleteModal = false;
            return;
        }

        try {
            Klien::findOrFail($this->deletingId)->delete();
            session()->flash('success', 'Data klien berhasil dihapus.');
        } catch (QueryException) {
            session()->flash('error', 'Klien tidak dapat dihapus karena masih memiliki data proyek terkait.');
        }

        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->deletingName = '';
    }

    public function render()
    {
        $kliens = Klien::query()
            ->withCount('proyek')
            ->when($this->search !== '', function ($q) {
                $term = '%' . trim($this->search) . '%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('nama', 'ilike', $term)
                        ->orWhere('email', 'ilike', $term)
                        ->orWhere('instagram', 'ilike', $term);
                });
            })
            ->latest('id')
            ->paginate(10);

        return view('livewire.klien.klien-index', [
            'kliens' => $kliens,
        ]);
    }
}
