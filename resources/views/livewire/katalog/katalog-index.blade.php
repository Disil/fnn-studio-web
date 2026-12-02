<div class="space-y-6">
    {{-- Header & Action Buttons --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-ink">Master Katalog Layanan</h2>
            <p class="mt-0.5 text-sm text-ink-muted">Kelola unit bisnis, jenis layanan, dan paket harga studio &amp; innovation.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" wire:click="openUnitModal"
                class="inline-flex items-center gap-1.5 rounded-lg border border-ink/20 bg-white px-3.5 py-2 text-sm font-medium text-ink shadow-xs hover:bg-surface">
                + Unit Bisnis
            </button>
            <button type="button" wire:click="openLayananModal"
                class="inline-flex items-center gap-1.5 rounded-lg border border-ink/20 bg-white px-3.5 py-2 text-sm font-medium text-ink shadow-xs hover:bg-surface">
                + Jenis Layanan
            </button>
            <button type="button" wire:click="openPaketModal"
                class="inline-flex items-center gap-1.5 rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-brand-dark">
                + Tambah Paket
            </button>
        </div>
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

    {{-- Unit Bisnis Cards --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        @foreach ($units as $unit)
            <div class="flex items-start justify-between rounded-xl border border-ink/10 bg-white p-5 shadow-xs">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex h-2.5 w-2.5 rounded-full {{ str_contains(strtolower($unit->nama_unit), 'studio') ? 'bg-brand' : 'bg-success' }}"></span>
                        <h3 class="text-base font-semibold text-ink">{{ $unit->nama_unit }}</h3>
                    </div>
                    <p class="mt-1 text-sm text-ink-muted">{{ $unit->lokasi ?? 'Lokasi belum diatur' }}</p>
                    <span class="mt-2 inline-flex items-center rounded-md bg-canvas/60 px-2 py-0.5 text-xs font-medium text-ink">
                        {{ $unit->jenis_layanan_count }} Jenis Layanan
                    </span>
                </div>
                <div class="flex items-center gap-1">
                    <button type="button" wire:click="openUnitModal({{ $unit->id }})"
                        class="rounded-md px-2.5 py-1.5 text-xs font-medium text-brand hover:bg-brand/10">
                        Edit
                    </button>
                    <button type="button" wire:click="confirmDelete('unit', {{ $unit->id }}, '{{ addslashes($unit->nama_unit) }}')"
                        class="rounded-md px-2.5 py-1.5 text-xs font-medium text-accent hover:bg-accent/5">
                        Hapus
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Filter Bar --}}
    <div class="rounded-xl border border-ink/10 bg-white p-4 shadow-xs">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div>
                <label class="mb-1 block text-xs font-medium text-ink-muted">Cari Paket / Layanan</label>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama layanan, kode, atau deskripsi..."
                    class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink placeholder-ink-muted/60 focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-ink-muted">Filter Unit Bisnis</label>
                <select wire:model.live="filterUnitId"
                    class="w-full rounded-lg border border-ink/20 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                    <option value="">Semua Unit Bisnis</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-ink-muted">Filter Satuan</label>
                <select wire:model.live="filterSatuan"
                    class="w-full rounded-lg border border-ink/20 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                    <option value="">Semua Satuan</option>
                    <option value="paket">Paket</option>
                    <option value="menit">Menit</option>
                    <option value="modul">Modul</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Jenis Layanan Compact List --}}
    <div class="rounded-xl border border-ink/10 bg-white shadow-xs">
        <div class="border-b border-ink/10 px-5 py-3.5">
            <h3 class="text-sm font-semibold text-ink">Daftar Jenis Layanan</h3>
        </div>
        <div class="divide-y divide-ink/5">
            @forelse ($jenisLayananList as $layanan)
                <div class="flex flex-col gap-2 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="rounded-md bg-canvas/60 px-2 py-0.5 font-mono text-xs font-semibold text-ink">
                            {{ $layanan->kode }}
                        </span>
                        <span class="text-sm font-medium text-ink">{{ $layanan->nama }}</span>
                        <span class="rounded-full bg-brand/10 px-2.5 py-0.5 text-xs font-medium text-brand">
                            {{ $layanan->unitBisnis?->nama_unit }}
                        </span>
                        <span class="text-xs text-ink-muted/70">({{ $layanan->paket_count }} paket)</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <button type="button" wire:click="openLayananModal({{ $layanan->id }})"
                            class="rounded-md px-2.5 py-1 text-xs font-medium text-brand hover:bg-brand/10">
                            Edit
                        </button>
                        <button type="button" wire:click="confirmDelete('layanan', {{ $layanan->id }}, '{{ addslashes($layanan->nama) }}')"
                            class="rounded-md px-2.5 py-1 text-xs font-medium text-accent hover:bg-accent/5">
                            Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div class="px-5 py-6 text-center text-sm text-ink-muted">
                    Belum ada jenis layanan untuk filter yang dipilih.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Paket Table --}}
    <div class="overflow-hidden rounded-xl border border-ink/10 bg-white shadow-xs">
        <div class="border-b border-ink/10 px-5 py-3.5">
            <h3 class="text-sm font-semibold text-ink">Daftar Paket Harga</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ink/10 text-left text-sm">
                <thead class="bg-surface text-xs font-semibold uppercase tracking-wider text-ink-muted">
                    <tr>
                        <th class="px-5 py-3">Unit &amp; Layanan</th>
                        <th class="px-5 py-3">Deskripsi Paket</th>
                        <th class="px-5 py-3">Harga Dasar</th>
                        <th class="px-5 py-3">Satuan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink/5 bg-white">
                    @forelse ($pakets as $paket)
                        <tr class="hover:bg-surface/70">
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-ink">{{ $paket->jenisLayanan?->nama }}</div>
                                <div class="text-xs text-ink-muted">
                                    {{ $paket->jenisLayanan?->unitBisnis?->nama_unit }} &bull;
                                    <span class="font-mono">{{ $paket->jenisLayanan?->kode }}</span>
                                </div>
                            </td>
                            <td class="max-w-md px-5 py-3.5 text-ink-muted">
                                {{ $paket->deskripsi ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-ink">
                                Rp {{ number_format((float) $paket->harga_dasar, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                @php
                                    $satuanClass = match ($paket->satuan) {
                                        'paket' => 'bg-brand/10 text-brand ring-brand/20',
                                        'menit' => 'bg-highlight/15 text-ink ring-highlight/60',
                                        'modul' => 'bg-success/5 text-success ring-success/20',
                                        default => 'bg-ink/5 text-ink-muted ring-ink/15',
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize ring-1 ring-inset {{ $satuanClass }}">
                                    {{ $paket->satuan }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button" wire:click="openPaketModal({{ $paket->id }})"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium text-brand hover:bg-brand/10">
                                    Edit
                                </button>
                                <button type="button" wire:click="confirmDelete('paket', {{ $paket->id }}, '{{ addslashes($paket->jenisLayanan?->nama ?? 'Paket #' . $paket->id) }}')"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium text-accent hover:bg-accent/5">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-ink-muted">
                                Tidak ada paket yang cocok dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pakets->hasPages())
            <div class="border-t border-ink/10 px-5 py-3">
                {{ $pakets->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Unit Bisnis --}}
    @if ($showUnitModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-brand/50 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-ink">
                    {{ $editingUnitId ? 'Edit Unit Bisnis' : 'Tambah Unit Bisnis' }}
                </h3>
                <form wire:submit="saveUnit" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-ink">Nama Unit</label>
                        <input type="text" wire:model="unitNama" required
                            class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                        @error('unitNama') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink">Lokasi</label>
                        <input type="text" wire:model="unitLokasi"
                            class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                        @error('unitLokasi') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showUnitModal', false)"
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

    {{-- Modal Jenis Layanan --}}
    @if ($showLayananModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-brand/50 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-ink">
                    {{ $editingLayananId ? 'Edit Jenis Layanan' : 'Tambah Jenis Layanan' }}
                </h3>
                <form wire:submit="saveLayanan" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-ink">Unit Bisnis</label>
                        <select wire:model="layananUnitId" required
                            class="mt-1 w-full rounded-lg border border-ink/20 bg-white px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            <option value="">Pilih Unit Bisnis</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                            @endforeach
                        </select>
                        @error('layananUnitId') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink">Kode Layanan</label>
                        <input type="text" wire:model="layananKode" placeholder="FOTO-WISUDA" required
                            class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm uppercase focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                        @error('layananKode') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink">Nama Layanan</label>
                        <input type="text" wire:model="layananNama" placeholder="Fotografi Wisuda" required
                            class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                        @error('layananNama') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showLayananModal', false)"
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

    {{-- Modal Paket --}}
    @if ($showPaketModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-brand/50 p-4">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-ink">
                    {{ $editingPaketId ? 'Edit Paket Layanan' : 'Tambah Paket Layanan' }}
                </h3>
                <form wire:submit="savePaket" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-ink">Jenis Layanan</label>
                        <select wire:model="paketJenisLayananId" required
                            class="mt-1 w-full rounded-lg border border-ink/20 bg-white px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            <option value="">Pilih Jenis Layanan</option>
                            @foreach ($allJenisLayanan as $layanan)
                                <option value="{{ $layanan->id }}">
                                    {{ $layanan->unitBisnis?->nama_unit }} — {{ $layanan->nama }} ({{ $layanan->kode }})
                                </option>
                            @endforeach
                        </select>
                        @error('paketJenisLayananId') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-ink">Harga Dasar (Rp)</label>
                            <input type="number" step="0.01" min="1" wire:model="paketHargaDasar" required
                                class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                            @error('paketHargaDasar') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink">Satuan</label>
                            <select wire:model="paketSatuan" required
                                class="mt-1 w-full rounded-lg border border-ink/20 bg-white px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                                <option value="paket">Paket</option>
                                <option value="menit">Menit</option>
                                <option value="modul">Modul</option>
                            </select>
                            @error('paketSatuan') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink">Deskripsi Paket</label>
                        <textarea rows="3" wire:model="paketDeskripsi"
                            class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none"></textarea>
                        @error('paketDeskripsi') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showPaketModal', false)"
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

    {{-- Modal Konfirmasi Delete --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-brand/50 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-ink">Konfirmasi Hapus</h3>
                <p class="mt-2 text-sm text-ink-muted">
                    Apakah Anda yakin ingin menghapus <span class="font-semibold text-ink">{{ $deleteLabel }}</span>?
                    Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showDeleteModal', false)"
                        class="rounded-lg border border-ink/20 px-4 py-2 text-sm font-medium text-ink hover:bg-surface">
                        Batal
                    </button>
                    <button type="button" wire:click="executeDelete"
                        class="rounded-lg bg-accent px-4 py-2 text-sm font-semibold text-white hover:bg-accent-dark">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
