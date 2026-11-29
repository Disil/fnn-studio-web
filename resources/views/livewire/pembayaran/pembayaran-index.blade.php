<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Pembayaran</h2>
            <p class="mt-0.5 text-sm text-slate-500">Kelola tagihan DP, termin, pelunasan, dan verifikasi pembayaran klien.</p>
        </div>
        <button type="button" wire:click="openCreateModal"
            class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">
            + Tambah Termin
        </button>
    </div>

    {{-- Flash --}}
    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filters --}}
    <div class="grid grid-cols-1 gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-xs md:grid-cols-12">
        <div class="md:col-span-6">
            <label class="mb-1 block text-xs font-medium text-slate-600">Cari Invoice / Kode Proyek / Klien</label>
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari INV-..., PRJ-..., atau nama klien..."
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:outline-none">
        </div>
        <div class="md:col-span-3">
            <label class="mb-1 block text-xs font-medium text-slate-600">Status Pembayaran</label>
            <select wire:model.live="filterStatus"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="belum_bayar">Belum Bayar</option>
                <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
                <option value="lunas">Lunas</option>
                <option value="gagal">Gagal</option>
                <option value="refund">Refund</option>
            </select>
        </div>
        <div class="md:col-span-3">
            <label class="mb-1 block text-xs font-medium text-slate-600">Jenis Pembayaran</label>
            <select wire:model.live="filterJenis"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                <option value="">Semua Jenis</option>
                <option value="dp">DP</option>
                <option value="termin">Termin</option>
                <option value="pelunasan">Pelunasan</option>
            </select>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Nomor Invoice</th>
                        <th class="px-5 py-3">Proyek &amp; Klien</th>
                        <th class="px-5 py-3">Jenis / Metode</th>
                        <th class="px-5 py-3 text-right">Jumlah</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Tanggal Bayar</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($pembayarans as $bayar)
                        @php
                            $payBadge = match ($bayar->status_pembayaran) {
                                'lunas' => 'bg-emerald-100 text-emerald-800',
                                'menunggu_verifikasi' => 'bg-sky-100 text-sky-800',
                                'belum_bayar' => 'bg-amber-100 text-amber-800',
                                'gagal', 'refund' => 'bg-rose-100 text-rose-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-semibold text-slate-900">
                                {{ $bayar->nomor_invoice }}
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($bayar->proyek)
                                    <a href="{{ route('proyek.show', $bayar->proyek) }}" class="font-semibold text-indigo-600 hover:underline">
                                        {{ $bayar->proyek->kode_proyek }}
                                    </a>
                                    <div class="text-xs text-slate-600">{{ $bayar->proyek->klien?->nama ?? '-' }}</div>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="text-xs font-semibold uppercase text-slate-800">{{ $bayar->jenis_pembayaran }}</span>
                                <div class="text-xs text-slate-500">{{ str_replace('_', ' ', $bayar->metode_pembayaran ?? '-') }}</div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right font-semibold text-slate-900">
                                Rp {{ number_format((float) $bayar->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $payBadge }}">
                                    {{ str_replace('_', ' ', $bayar->status_pembayaran) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500">
                                {{ $bayar->tanggal_bayar ? $bayar->tanggal_bayar->format('d M Y H:i') : '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                @if ($bayar->status_pembayaran !== 'lunas')
                                    <button type="button" wire:click="verifyPayment({{ $bayar->id }})"
                                        class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-500">
                                        Verifikasi Lunas
                                    </button>
                                @else
                                    <span class="text-xs font-medium text-emerald-600">Terverifikasi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-sm text-slate-500">
                                Tidak ada data pembayaran ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pembayarans->hasPages())
            <div class="border-t border-slate-200 px-5 py-3">
                {{ $pembayarans->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Tambah Termin --}}
    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-slate-900">Tambah Termin Pembayaran</h3>
                    <button type="button" wire:click="$set('showCreateModal', false)" class="text-slate-400 hover:text-slate-600">&times;</button>
                </div>

                <form wire:submit="savePayment" class="mt-4 space-y-4">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Pilih Proyek</label>
                        <select wire:model="proyek_id"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                            <option value="">-- Pilih Proyek --</option>
                            @foreach ($proyeks as $prj)
                                <option value="{{ $prj->id }}">
                                    {{ $prj->kode_proyek }} — {{ $prj->klien?->nama }} (Rp {{ number_format((float) $prj->total_harga, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('proyek_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Jenis Pembayaran</label>
                            <select wire:model="jenis_pembayaran"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                                <option value="dp">DP</option>
                                <option value="termin">Termin</option>
                                <option value="pelunasan">Pelunasan</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Metode</label>
                            <select wire:model="metode_pembayaran"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                                <option value="transfer_bank">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                                <option value="tunai">Tunai</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Jumlah (Rp)</label>
                        <input type="number" step="1000" min="1" wire:model="jumlah"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        @error('jumlah') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Catatan</label>
                        <input type="text" wire:model="catatan"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showCreateModal', false)"
                            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                            Simpan Tagihan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
