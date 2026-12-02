<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-ink">Manajemen Kru &amp; User</h2>
            <p class="mt-0.5 text-sm text-ink-muted">Kelola akun staff dan freelancer, keahlian, serta status aktif.</p>
        </div>
        <button type="button" wire:click="openCreateModal"
            class="inline-flex items-center gap-1.5 rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-brand-dark">
            + Tambah Kru
        </button>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="rounded-lg border border-success/20 bg-success/5 px-4 py-3 text-sm text-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="rounded-lg border border-accent/20 bg-accent/5 px-4 py-3 text-sm text-accent">
            {{ session('error') }}
        </div>
    @endif

    {{-- Filter Bar --}}
    <div class="rounded-xl border border-ink/10 bg-white p-4 shadow-xs">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-ink-muted">Cari Kru</label>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama, email, atau keahlian..."
                    class="w-full rounded-lg border border-ink/20 px-3.5 py-2 text-sm text-ink placeholder-ink-muted/60 focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-ink-muted">Filter Role</label>
                <select wire:model.live="filterRole"
                    class="w-full rounded-lg border border-ink/20 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                    <option value="">Semua Role</option>
                    <option value="owner">Owner</option>
                    <option value="staff">Staff</option>
                    <option value="freelance">Freelance</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-ink/10 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ink/10 text-left text-sm">
                <thead class="bg-surface text-xs font-semibold uppercase tracking-wider text-ink-muted">
                    <tr>
                        <th class="px-5 py-3">Nama &amp; Email</th>
                        <th class="px-5 py-3">Role</th>
                        <th class="px-5 py-3">Keahlian</th>
                        <th class="px-5 py-3 text-center">Beban Proyek Aktif</th>
                        <th class="px-5 py-3 text-center">Status Akun</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink/5 bg-white">
                    @forelse ($users as $user)
                        <tr class="hover:bg-surface/70">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-ink">{{ $user->nama }}</div>
                                <div class="text-xs text-ink-muted">{{ $user->email }}</div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                @php
                                    $roleBadge = match ($user->role) {
                                        'owner' => 'bg-brand/10 text-brand ring-brand/20',
                                        'staff' => 'bg-brand/5 text-brand ring-brand/20',
                                        'freelance' => 'bg-success/5 text-success ring-success/20',
                                        default => 'bg-ink/5 text-ink-muted ring-ink/15',
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase ring-1 ring-inset {{ $roleBadge }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-ink-muted">
                                {{ $user->keahlian ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-center">
                                @if ($user->active_projects_count > 0)
                                    <span class="inline-flex items-center rounded-full bg-highlight/15 px-2.5 py-0.5 text-xs font-medium text-ink ring-1 ring-inset ring-highlight/60">
                                        Sibuk ({{ $user->active_projects_count }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-canvas/60 px-2.5 py-0.5 text-xs font-medium text-ink-muted">
                                        Tersedia
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-center">
                                <button type="button" wire:click="toggleActive({{ $user->id }})"
                                    @if ($user->id === auth()->id()) disabled @endif
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset transition {{ $user->is_active ? 'bg-success/5 text-success ring-success/20 hover:bg-success/10' : 'bg-accent/5 text-accent ring-accent/20 hover:bg-accent/10' }} disabled:cursor-not-allowed disabled:opacity-60">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button" wire:click="openEditModal({{ $user->id }})"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium text-brand hover:bg-brand/10">
                                    Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-ink-muted">
                                Tidak ada data kru yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-ink/10 px-5 py-3">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    {{-- Create / Edit Modal --}}
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-brand/50 p-4">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-ink">
                    {{ $editingId ? 'Edit Data Kru' : 'Tambah Kru Baru' }}
                </h3>
                <form wire:submit="save" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-ink">Nama Lengkap</label>
                        <input type="text" wire:model="nama" required
                            class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                        @error('nama') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-ink">Email</label>
                            <input type="email" wire:model="email" required
                                class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            @error('email') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink">Role</label>
                            <select wire:model="role" required
                                class="mt-1 w-full rounded-lg border border-ink/20 bg-white px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                                <option value="freelance">Freelance</option>
                                <option value="staff">Staff</option>
                                <option value="owner">Owner</option>
                            </select>
                            @error('role') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink">
                            Password {{ $editingId ? '(Kosongkan jika tidak diubah)' : '' }}
                        </label>
                        <input type="password" wire:model="password" {{ $editingId ? '' : 'required' }}
                            class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                        @error('password') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink">Keahlian</label>
                        <input type="text" wire:model="keahlian" placeholder="Contoh: Fotografer Studio & Lighting / Animator 3D"
                            class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                        @error('keahlian') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-center gap-2">
                        <input id="is_active" type="checkbox" wire:model="is_active"
                            class="h-4 w-4 rounded border-ink/20 text-brand focus:ring-brand">
                        <label for="is_active" class="text-sm font-medium text-ink">Akun Aktif</label>
                        @error('is_active') <p class="text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showFormModal', false)"
                            class="rounded-lg border border-ink/20 px-4 py-2 text-sm font-medium text-ink hover:bg-surface">
                            Batal
                        </button>
                        <button type="submit"
                            class="rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white hover:bg-brand-dark">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
