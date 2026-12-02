<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-ink">Manajemen Data Klien</h2>
            <p class="mt-0.5 text-sm text-ink-muted">Daftar klien studio fotografi &amp; produksi multimedia.</p>
        </div>
        <button type="button" wire:click="openCreateModal"
            class="inline-flex items-center gap-1.5 rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-brand-dark">
            + Tambah Klien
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

    {{-- Search Bar --}}
    <div class="rounded-xl border border-ink/10 bg-white p-4 shadow-xs">
        <label class="mb-1 block text-xs font-medium text-ink-muted">Cari Klien</label>
        <input type="text" wire:model.live.debounce.300ms="search"
            placeholder="Cari berdasarkan nama, email, atau handle Instagram..."
            class="w-full rounded-lg border border-ink/20 px-3.5 py-2 text-sm text-ink placeholder-ink-muted/60 focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-ink/10 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ink/10 text-left text-sm">
                <thead class="bg-surface text-xs font-semibold uppercase tracking-wider text-ink-muted">
                    <tr>
                        <th class="px-5 py-3">Nama &amp; Email</th>
                        <th class="px-5 py-3">Telepon</th>
                        <th class="px-5 py-3">Instagram</th>
                        <th class="px-5 py-3">Lokasi</th>
                        <th class="px-5 py-3 text-center">Total Proyek</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink/5 bg-white">
                    @forelse ($kliens as $klien)
                        <tr class="hover:bg-surface/70">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-ink">{{ $klien->nama }}</div>
                                <div class="text-xs text-ink-muted">{{ $klien->email }}</div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-ink-muted">
                                {{ $klien->nomor_telepon ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-ink-muted">
                                {{ $klien->instagram ?? '-' }}
                            </td>
                            <td class="max-w-xs truncate px-5 py-3.5 text-ink-muted">
                                {{ $klien->lokasi ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-center">
                                <span class="inline-flex items-center rounded-full bg-canvas/60 px-2.5 py-0.5 text-xs font-medium text-ink">
                                    {{ $klien->proyek_count }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button" wire:click="openEditModal({{ $klien->id }})"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium text-brand hover:bg-brand/10">
                                    Edit
                                </button>
                                <button type="button" wire:click="confirmDelete({{ $klien->id }})"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium text-accent hover:bg-accent/5">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-ink-muted">
                                Tidak ada data klien yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kliens->hasPages())
            <div class="border-t border-ink/10 px-5 py-3">
                {{ $kliens->links() }}
            </div>
        @endif
    </div>

    {{-- Create / Edit Modal --}}
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-brand/50 p-4">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-ink">
                    {{ $editingId ? 'Edit Data Klien' : 'Tambah Klien Baru' }}
                </h3>
                <form wire:submit="save" class="mt-4 space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-ink">Nama Lengkap</label>
                            <input type="text" wire:model="nama" required
                                class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            @error('nama') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink">Email</label>
                            <input type="email" wire:model="email" required
                                class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            @error('email') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-ink">Nomor Telepon / WA</label>
                            <input type="text" wire:model="nomor_telepon" placeholder="0812..."
                                class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            @error('nomor_telepon') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink">Instagram</label>
                            <input type="text" wire:model="instagram" placeholder="@username"
                                class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            @error('instagram') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink">Lokasi / Alamat</label>
                        <input type="text" wire:model="lokasi" placeholder="Jakarta Timur"
                            class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                        @error('lokasi') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink">Catatan</label>
                        <textarea rows="2" wire:model="catatan"
                            class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none"></textarea>
                        @error('catatan') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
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

    {{-- Delete Confirmation Modal --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-brand/50 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-ink">Hapus Data Klien</h3>
                <p class="mt-2 text-sm text-ink-muted">
                    Apakah Anda yakin ingin menghapus klien <span class="font-semibold text-ink">{{ $deletingName }}</span>?
                </p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showDeleteModal', false)"
                        class="rounded-lg border border-ink/20 px-4 py-2 text-sm font-medium text-ink hover:bg-surface">
                        Batal
                    </button>
                    <button type="button" wire:click="delete"
                        class="rounded-lg bg-accent px-4 py-2 text-sm font-semibold text-white hover:bg-accent-dark">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
