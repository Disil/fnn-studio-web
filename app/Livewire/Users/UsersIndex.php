<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Manajemen Kru & User')]
class UsersIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterRole = '';

    // Form Modal
    public bool $showFormModal = false;
    public ?int $editingId = null;
    public string $nama = '';
    public string $email = '';
    public string $password = '';
    public string $role = 'freelance';
    public string $keahlian = '';
    public bool $is_active = true;

    public function mount(): void
    {
        abort_unless(auth()->user()?->isOwner(), 403);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterRole(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        abort_unless(auth()->user()?->isOwner(), 403);
        $this->resetValidation();

        $this->editingId = null;
        $this->nama = '';
        $this->email = '';
        $this->password = '';
        $this->role = 'freelance';
        $this->keahlian = '';
        $this->is_active = true;
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        abort_unless(auth()->user()?->isOwner(), 403);
        $this->resetValidation();

        $user = User::findOrFail($id);
        $this->editingId = $user->id;
        $this->nama = $user->nama;
        $this->email = $user->email;
        $this->password = '';
        $this->role = $user->role;
        $this->keahlian = $user->keahlian ?? '';
        $this->is_active = (bool) $user->is_active;
        $this->showFormModal = true;
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->isOwner(), 403);

        $passwordRules = $this->editingId
            ? ['nullable', 'string', 'min:6']
            : ['required', 'string', 'min:6'];

        $validated = $this->validate([
            'nama' => ['required', 'string', 'max:250'],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($this->editingId),
            ],
            'password' => $passwordRules,
            'role' => ['required', Rule::in(['owner', 'staff', 'freelance'])],
            'keahlian' => ['nullable', 'string', 'max:150'],
            'is_active' => ['boolean'],
        ], [], [
            'nama' => 'nama',
            'email' => 'email',
            'password' => 'password',
            'role' => 'role',
            'keahlian' => 'keahlian',
            'is_active' => 'status aktif',
        ]);

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);

            if ($user->id === auth()->id() && ! $validated['is_active']) {
                $this->addError('is_active', 'Anda tidak dapat menonaktifkan akun sendiri.');
                return;
            }

            $payload = [
                'nama' => trim($validated['nama']),
                'email' => strtolower(trim($validated['email'])),
                'role' => $validated['role'],
                'keahlian' => $validated['keahlian'] ?: null,
                'is_active' => (bool) $validated['is_active'],
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = $validated['password'];
            }

            $user->update($payload);
            session()->flash('success', 'Data kru berhasil diperbarui.');
        } else {
            User::create([
                'nama' => trim($validated['nama']),
                'email' => strtolower(trim($validated['email'])),
                'password' => $validated['password'],
                'role' => $validated['role'],
                'keahlian' => $validated['keahlian'] ?: null,
                'is_active' => (bool) $validated['is_active'],
            ]);
            session()->flash('success', 'Akun kru baru berhasil ditambahkan.');
        }

        $this->showFormModal = false;
    }

    public function toggleActive(int $id): void
    {
        abort_unless(auth()->user()?->isOwner(), 403);

        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            session()->flash('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
            return;
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        $statusLabel = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        session()->flash('success', "Akun {$user->nama} berhasil {$statusLabel}.");
    }

    public function render()
    {
        $users = User::query()
            ->withCount([
                'assignedProjects as active_projects_count' => fn ($q) => $q->whereIn('status', ['in_progress', 'revisi']),
            ])
            ->when($this->filterRole !== '', fn ($q) => $q->where('role', $this->filterRole))
            ->when($this->search !== '', function ($q) {
                $term = '%' . trim($this->search) . '%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('nama', 'ilike', $term)
                        ->orWhere('email', 'ilike', $term)
                        ->orWhere('keahlian', 'ilike', $term);
                });
            })
            ->orderByRaw("CASE role WHEN 'owner' THEN 1 WHEN 'staff' THEN 2 ELSE 3 END")
            ->orderBy('nama')
            ->paginate(10);

        return view('livewire.users.users-index', [
            'users' => $users,
        ]);
    }
}
