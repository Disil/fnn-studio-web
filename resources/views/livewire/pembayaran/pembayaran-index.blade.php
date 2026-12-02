<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-ink">Manajemen Pembayaran</h2>
            <p class="mt-0.5 text-sm text-ink-muted">Kelola tagihan DP, termin, pelunasan, dan verifikasi pembayaran klien.</p>
        </div>
        <button type="button" wire:click="openCreateModal"
            class="inline-flex items-center gap-1.5 rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-brand-dark">
            + Tambah Termin
        </button>
    </div>

    {{-- Flash --}}
    @if (session('success'))
        <div class="rounded-lg border border-success/20 bg-success/5 px-4 py-3 text-sm text-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filters --}}
    <div class="grid grid-cols-1 gap-4 rounded-xl border border-ink/10 bg-white p-4 shadow-xs md:grid-cols-12">
        <div class="md:col-span-6">
            <label class="mb-1 block text-xs font-medium text-ink-muted">Cari Invoice / Kode Proyek / Klien</label>
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari INV-..., PRJ-..., atau nama klien..."
                class="w-full rounded-lg border border-ink/20 px-3.5 py-2 text-sm text-ink placeholder-ink-muted/60 focus:border-brand focus:outline-none">
        </div>
        <div class="md:col-span-3">
            <label class="mb-1 block text-xs font-medium text-ink-muted">Status Pembayaran</label>
            <select wire:model.live="filterStatus"
                class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                <option value="">Semua Status</option>
                <option value="belum_bayar">Belum Bayar</option>
                <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
                <option value="lunas">Lunas</option>
                <option value="gagal">Gagal</option>
                <option value="refund">Refund</option>
            </select>
        </div>
        <div class="md:col-span-3">
            <label class="mb-1 block text-xs font-medium text-ink-muted">Jenis Pembayaran</label>
            <select wire:model.live="filterJenis"
                class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                <option value="">Semua Jenis</option>
                <option value="dp">DP</option>
                <option value="termin">Termin</option>
                <option value="pelunasan">Pelunasan</option>
            </select>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-ink/10 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ink/10 text-left text-sm">
                <thead class="bg-surface text-xs font-semibold uppercase tracking-wider text-ink-muted">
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
                <tbody class="divide-y divide-ink/5 bg-white">
                    @forelse ($pembayarans as $bayar)
                        @php
                            $payBadge = match ($bayar->status_pembayaran) {
                                'lunas' => 'bg-success/10 text-success',
                                'menunggu_verifikasi' => 'bg-brand/10 text-brand',
                                'belum_bayar' => 'bg-highlight/30 text-ink',
                                'gagal', 'refund' => 'bg-accent/10 text-accent',
                                default => 'bg-ink/5 text-ink-muted',
                            };
                        @endphp
                        <tr class="hover:bg-surface/70">
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-semibold text-ink">
                                {{ $bayar->nomor_invoice }}
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($bayar->proyek)
                                    <a href="{{ route('proyek.show', $bayar->proyek) }}" class="font-semibold text-brand hover:underline">
                                        {{ $bayar->proyek->kode_proyek }}
                                    </a>
                                    <div class="text-xs text-ink-muted">{{ $bayar->proyek->klien?->nama ?? '-' }}</div>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="text-xs font-semibold uppercase text-ink">{{ $bayar->jenis_pembayaran }}</span>
                                <div class="text-xs text-ink-muted">{{ str_replace('_', ' ', $bayar->metode_pembayaran ?? '-') }}</div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right font-semibold text-ink">
                                Rp {{ number_format((float) $bayar->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $payBadge }}">
                                    {{ str_replace('_', ' ', $bayar->status_pembayaran) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-ink-muted">
                                {{ $bayar->tanggal_bayar ? $bayar->tanggal_bayar->format('d M Y H:i') : '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                @if ($bayar->status_pembayaran !== 'lunas')
                                    <button type="button" wire:click="verifyPayment({{ $bayar->id }})"
                                        class="rounded-lg bg-success px-3 py-1.5 text-xs font-semibold text-white hover:bg-success/90">
                                        Verifikasi Lunas
                                    </button>
                                @else
                                    <span class="text-xs font-medium text-success">Terverifikasi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-sm text-ink-muted">
                                Tidak ada data pembayaran ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pembayarans->hasPages())
            <div class="border-t border-ink/10 px-5 py-3">
                {{ $pembayarans->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Tambah Termin --}}
    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-brand/50 p-4">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-ink/5 pb-3">
                    <h3 class="text-base font-bold text-ink">Tambah Termin Pembayaran</h3>
                    <button type="button" wire:click="$set('showCreateModal', false)" class="text-ink-muted/70 hover:text-ink-muted">&times;</button>
                </div>

                <form wire:submit="savePayment" class="mt-4 space-y-4">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-ink-muted">Pilih Proyek</label>
                        <select wire:model="proyek_id"
                            class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                            <option value="">-- Pilih Proyek --</option>
                            @foreach ($proyeks as $prj)
                                <option value="{{ $prj->id }}">
                                    {{ $prj->kode_proyek }} — {{ $prj->klien?->nama }} (Rp {{ number_format((float) $prj->total_harga, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('proyek_id') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-ink-muted">Jenis Pembayaran</label>
                            <select wire:model="jenis_pembayaran"
                                class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                                <option value="dp">DP</option>
                                <option value="termin">Termin</option>
                                <option value="pelunasan">Pelunasan</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-ink-muted">Metode</label>
                            <select wire:model="metode_pembayaran"
                                class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                                <option value="transfer_bank">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                                <option value="tunai">Tunai</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-ink-muted">Jumlah (Rp)</label>
                        <input type="number" step="1000" min="1" wire:model="jumlah"
                            class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                        @error('jumlah') <p class="mt-1 text-xs text-accent">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-ink-muted">Catatan</label>
                        <input type="text" wire:model="catatan"
                            class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showCreateModal', false)"
                            class="rounded-lg border border-ink/20 px-4 py-2 text-sm font-semibold text-ink hover:bg-surface">
                            Batal
                        </button>
                        <button type="submit"
                            class="rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white hover:bg-brand-dark">
                            Simpan Tagihan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
