<div class="space-y-6">
    {{-- Header & Action Buttons --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Master Katalog Layanan</h2>
            <p class="mt-0.5 text-sm text-slate-500">Kelola unit bisnis, jenis layanan, dan paket harga studio &amp; innovation.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" wire:click="openUnitModal"
                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-xs hover:bg-slate-50">
                + Unit Bisnis
            </button>
            <button type="button" wire:click="openLayananModal"
                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-xs hover:bg-slate-50">
                + Jenis Layanan
            </button>
            <button type="button" wire:click="openPaketModal"
                class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">
                + Tambah Paket
            </button>
        </div>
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

    {{-- Unit Bisnis Cards --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        @foreach ($units as $unit)
            <div class="flex items-start justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex h-2.5 w-2.5 rounded-full {{ str_contains(strtolower($unit->nama_unit), 'studio') ? 'bg-indigo-600' : 'bg-emerald-600' }}"></span>
                        <h3 class="text-base font-semibold text-slate-900">{{ $unit->nama_unit }}</h3>
                    </div>
                    <p class="mt-1 text-sm text-slate-500">{{ $unit->lokasi ?? 'Lokasi belum diatur' }}</p>
                    <span class="mt-2 inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700">
                        {{ $unit->jenis_layanan_count }} Jenis Layanan
                    </span>
                </div>
                <div class="flex items-center gap-1">
                    <button type="button" wire:click="openUnitModal({{ $unit->id }})"
                        class="rounded-md px-2.5 py-1.5 text-xs font-medium text-indigo-600 hover:bg-indigo-50">
                        Edit
                    </button>
                    <button type="button" wire:click="confirmDelete('unit', {{ $unit->id }}, '{{ addslashes($unit->nama_unit) }}')"
                        class="rounded-md px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">
                        Hapus
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Filter Bar --}}
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Cari Paket / Layanan</label>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama layanan, kode, atau deskripsi..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Filter Unit Bisnis</label>
                <select wire:model.live="filterUnitId"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                    <option value="">Semua Unit Bisnis</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Filter Satuan</label>
                <select wire:model.live="filterSatuan"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                    <option value="">Semua Satuan</option>
                    <option value="paket">Paket</option>
                    <option value="menit">Menit</option>
                    <option value="modul">Modul</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Jenis Layanan Compact List --}}
    <div class="rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="border-b border-slate-200 px-5 py-3.5">
            <h3 class="text-sm font-semibold text-slate-900">Daftar Jenis Layanan</h3>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($jenisLayananList as $layanan)
                <div class="flex flex-col gap-2 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-700">
                            {{ $layanan->kode }}
                        </span>
                        <span class="text-sm font-medium text-slate-900">{{ $layanan->nama }}</span>
                        <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700">
                            {{ $layanan->unitBisnis?->nama_unit }}
                        </span>
                        <span class="text-xs text-slate-400">({{ $layanan->paket_count }} paket)</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <button type="button" wire:click="openLayananModal({{ $layanan->id }})"
                            class="rounded-md px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50">
                            Edit
                        </button>
                        <button type="button" wire:click="confirmDelete('layanan', {{ $layanan->id }}, '{{ addslashes($layanan->nama) }}')"
                            class="rounded-md px-2.5 py-1 text-xs font-medium text-rose-600 hover:bg-rose-50">
                            Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div class="px-5 py-6 text-center text-sm text-slate-500">
                    Belum ada jenis layanan untuk filter yang dipilih.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Paket Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="border-b border-slate-200 px-5 py-3.5">
            <h3 class="text-sm font-semibold text-slate-900">Daftar Paket Harga</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Unit &amp; Layanan</th>
                        <th class="px-5 py-3">Deskripsi Paket</th>
                        <th class="px-5 py-3">Harga Dasar</th>
                        <th class="px-5 py-3">Satuan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($pakets as $paket)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-slate-900">{{ $paket->jenisLayanan?->nama }}</div>
                                <div class="text-xs text-slate-500">
                                    {{ $paket->jenisLayanan?->unitBisnis?->nama_unit }} &bull;
                                    <span class="font-mono">{{ $paket->jenisLayanan?->kode }}</span>
                                </div>
                            </td>
                            <td class="max-w-md px-5 py-3.5 text-slate-600">
                                {{ $paket->deskripsi ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-slate-900">
                                Rp {{ number_format((float) $paket->harga_dasar, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                @php
                                    $satuanClass = match ($paket->satuan) {
                                        'paket' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
                                        'menit' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                        'modul' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                        default => 'bg-slate-100 text-slate-700 ring-slate-600/20',
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize ring-1 ring-inset {{ $satuanClass }}">
                                    {{ $paket->satuan }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button" wire:click="openPaketModal({{ $paket->id }})"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50">
                                    Edit
                                </button>
                                <button type="button" wire:click="confirmDelete('paket', {{ $paket->id }}, '{{ addslashes($paket->jenisLayanan?->nama ?? 'Paket #' . $paket->id) }}')"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium text-rose-600 hover:bg-rose-50">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">
                                Tidak ada paket yang cocok dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pakets->hasPages())
            <div class="border-t border-slate-200 px-5 py-3">
                {{ $pakets->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Unit Bisnis --}}
    @if ($showUnitModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-slate-900">
                    {{ $editingUnitId ? 'Edit Unit Bisnis' : 'Tambah Unit Bisnis' }}
                </h3>
                <form wire:submit="saveUnit" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nama Unit</label>
                        <input type="text" wire:model="unitNama" required
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                        @error('unitNama') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Lokasi</label>
                        <input type="text" wire:model="unitLokasi"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                        @error('unitLokasi') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showUnitModal', false)"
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

    {{-- Modal Jenis Layanan --}}
    @if ($showLayananModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-slate-900">
                    {{ $editingLayananId ? 'Edit Jenis Layanan' : 'Tambah Jenis Layanan' }}
                </h3>
                <form wire:submit="saveLayanan" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Unit Bisnis</label>
                        <select wire:model="layananUnitId" required
                            class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            <option value="">Pilih Unit Bisnis</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                            @endforeach
                        </select>
                        @error('layananUnitId') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Kode Layanan</label>
                        <input type="text" wire:model="layananKode" placeholder="FOTO-WISUDA" required
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                        @error('layananKode') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nama Layanan</label>
                        <input type="text" wire:model="layananNama" placeholder="Fotografi Wisuda" required
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                        @error('layananNama') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showLayananModal', false)"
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

    {{-- Modal Paket --}}
    @if ($showPaketModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-slate-900">
                    {{ $editingPaketId ? 'Edit Paket Layanan' : 'Tambah Paket Layanan' }}
                </h3>
                <form wire:submit="savePaket" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Jenis Layanan</label>
                        <select wire:model="paketJenisLayananId" required
                            class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            <option value="">Pilih Jenis Layanan</option>
                            @foreach ($allJenisLayanan as $layanan)
                                <option value="{{ $layanan->id }}">
                                    {{ $layanan->unitBisnis?->nama_unit }} — {{ $layanan->nama }} ({{ $layanan->kode }})
                                </option>
                            @endforeach
                        </select>
                        @error('paketJenisLayananId') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Harga Dasar (Rp)</label>
                            <input type="number" step="0.01" min="1" wire:model="paketHargaDasar" required
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            @error('paketHargaDasar') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Satuan</label>
                            <select wire:model="paketSatuan" required
                                class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                                <option value="paket">Paket</option>
                                <option value="menit">Menit</option>
                                <option value="modul">Modul</option>
                            </select>
                            @error('paketSatuan') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Deskripsi Paket</label>
                        <textarea rows="3" wire:model="paketDeskripsi"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"></textarea>
                        @error('paketDeskripsi') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showPaketModal', false)"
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

    {{-- Modal Konfirmasi Delete --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-slate-900">Konfirmasi Hapus</h3>
                <p class="mt-2 text-sm text-slate-600">
                    Apakah Anda yakin ingin menghapus <span class="font-semibold text-slate-900">{{ $deleteLabel }}</span>?
                    Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showDeleteModal', false)"
                        class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="button" wire:click="executeDelete"
                        class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-500">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
