<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Data Klien</h2>
            <p class="mt-0.5 text-sm text-slate-500">Daftar klien studio fotografi &amp; produksi multimedia.</p>
        </div>
        <button type="button" wire:click="openCreateModal"
            class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">
            + Tambah Klien
        </button>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- Search Bar --}}
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
        <label class="mb-1 block text-xs font-medium text-slate-600">Cari Klien</label>
        <input type="text" wire:model.live.debounce.300ms="search"
            placeholder="Cari berdasarkan nama, email, atau handle Instagram..."
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Nama &amp; Email</th>
                        <th class="px-5 py-3">Telepon</th>
                        <th class="px-5 py-3">Instagram</th>
                        <th class="px-5 py-3">Lokasi</th>
                        <th class="px-5 py-3 text-center">Total Proyek</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($kliens as $klien)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $klien->nama }}</div>
                                <div class="text-xs text-slate-500">{{ $klien->email }}</div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">
                                {{ $klien->nomor_telepon ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">
                                {{ $klien->instagram ?? '-' }}
                            </td>
                            <td class="max-w-xs truncate px-5 py-3.5 text-slate-600">
                                {{ $klien->lokasi ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-center">
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                    {{ $klien->proyek_count }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button" wire:click="openEditModal({{ $klien->id }})"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50">
                                    Edit
                                </button>
                                <button type="button" wire:click="confirmDelete({{ $klien->id }})"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium text-rose-600 hover:bg-rose-50">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-500">
                                Tidak ada data klien yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kliens->hasPages())
            <div class="border-t border-slate-200 px-5 py-3">
                {{ $kliens->links() }}
            </div>
        @endif
    </div>

    {{-- Create / Edit Modal --}}
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-slate-900">
                    {{ $editingId ? 'Edit Data Klien' : 'Tambah Klien Baru' }}
                </h3>
                <form wire:submit="save" class="mt-4 space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                            <input type="text" wire:model="nama" required
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            @error('nama') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Email</label>
                            <input type="email" wire:model="email" required
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Nomor Telepon / WA</label>
                            <input type="text" wire:model="nomor_telepon" placeholder="0812..."
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            @error('nomor_telepon') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Instagram</label>
                            <input type="text" wire:model="instagram" placeholder="@username"
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            @error('instagram') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Lokasi / Alamat</label>
                        <input type="text" wire:model="lokasi" placeholder="Jakarta Timur"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                        @error('lokasi') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Catatan</label>
                        <textarea rows="2" wire:model="catatan"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"></textarea>
                        @error('catatan') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showFormModal', false)"
                            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-slate-900">Hapus Data Klien</h3>
                <p class="mt-2 text-sm text-slate-600">
                    Apakah Anda yakin ingin menghapus klien <span class="font-semibold text-slate-900">{{ $deletingName }}</span>?
                </p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showDeleteModal', false)"
                        class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="button" wire:click="delete"
                        class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-500">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
