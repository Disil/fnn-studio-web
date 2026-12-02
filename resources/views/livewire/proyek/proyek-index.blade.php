<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-ink">
                {{ $isFreelance ? 'Tugas Proyek Saya' : 'Manajemen Proyek' }}
            </h2>
            <p class="mt-0.5 text-sm text-ink-muted">
                {{ $isFreelance
                    ? 'Daftar proyek yang ditugaskan kepada Anda.'
                    : 'Pantau seluruh proyek Studio & Innovation, penugasan kru, jadwal, revisi, dan pembayaran.' }}
            </p>
        </div>
        @if (!$isFreelance)
            <a href="{{ route('order.create') }}" target="_blank"
                class="inline-flex items-center gap-1.5 rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-brand-dark">
                + Form Order Baru
            </a>
        @endif
    </div>

    {{-- Filters --}}
    <div class="grid grid-cols-1 gap-4 rounded-xl border border-ink/10 bg-white p-4 shadow-xs md:grid-cols-12">
        <div class="md:col-span-5">
            <label class="mb-1 block text-xs font-medium text-ink-muted">Cari Kode / Judul / Klien</label>
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari PRJ-..., judul proyek, atau nama klien..."
                class="w-full rounded-lg border border-ink/20 px-3.5 py-2 text-sm text-ink placeholder-ink-muted/60 focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
        </div>

        <div class="md:col-span-3">
            <label class="mb-1 block text-xs font-medium text-ink-muted">Unit Bisnis</label>
            <select wire:model.live="filterUnit"
                class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                <option value="">Semua Unit Bisnis</option>
                @foreach ($units as $unit)
                    <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-3">
            <label class="mb-1 block text-xs font-medium text-ink-muted">Status Proyek</label>
            <select wire:model.live="filterStatus"
                class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="pending">Pending</option>
                <option value="terjadwal">Terjadwal</option>
                <option value="in_progress">In Progress</option>
                <option value="revisi">Revisi</option>
                <option value="selesai">Selesai</option>
                <option value="dibatalkan">Dibatalkan</option>
            </select>
        </div>

        <div class="flex items-end md:col-span-1">
            <button type="button" wire:click="resetFilters"
                class="w-full rounded-lg border border-ink/20 bg-white px-3 py-2 text-xs font-semibold text-ink hover:bg-surface">
                Reset
            </button>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-ink/10 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ink/10 text-left text-sm">
                <thead class="bg-surface text-xs font-semibold uppercase tracking-wider text-ink-muted">
                    <tr>
                        <th class="px-5 py-3">Kode &amp; Judul Proyek</th>
                        <th class="px-5 py-3">Klien</th>
                        <th class="px-5 py-3">Unit &amp; Paket</th>
                        <th class="px-5 py-3">Kru Ditugaskan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Total Harga</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink/5 bg-white">
                    @forelse ($proyeks as $proyek)
                        @php
                            $unitName = $proyek->paket?->jenisLayanan?->unitBisnis?->nama_unit ?? '-';
                            $isStudio = str_contains(strtolower($unitName), 'studio');

                            $statusBadge = match ($proyek->status) {
                                'pending' => 'bg-highlight/30 text-ink ring-highlight/60',
                                'terjadwal' => 'bg-brand/10 text-brand ring-brand/20',
                                'in_progress' => 'bg-brand text-white ring-brand',
                                'revisi' => 'bg-white text-accent ring-accent/40',
                                'selesai' => 'bg-success/10 text-success ring-success/20',
                                'dibatalkan' => 'bg-accent/10 text-accent ring-accent/20',
                                default => 'bg-ink/5 text-ink-muted ring-ink/15',
                            };
                        @endphp
                        <tr class="hover:bg-surface/70">
                            <td class="px-5 py-3.5">
                                <div class="font-mono text-xs font-semibold text-brand">
                                    {{ $proyek->kode_proyek }}
                                </div>
                                <div class="font-semibold text-ink">{{ $proyek->judul_proyek }}</div>
                                @if ($isStudio && $proyek->booking)
                                    <div class="mt-0.5 text-xs text-ink-muted">
                                        Sesi: {{ $proyek->booking->tanggal_sesi->format('d M Y') }}
                                        ({{ substr($proyek->booking->jam_mulai, 0, 5) }} - {{ substr($proyek->booking->jam_selesai, 0, 5) }})
                                    </div>
                                @elseif (!$isStudio && $proyek->tenggat_waktu)
                                    <div class="mt-0.5 text-xs text-ink-muted">
                                        Deadline: {{ $proyek->tenggat_waktu->format('d M Y') }} &bull; Revisi: {{ $proyek->revisi_count }}/{{ $proyek->maks_revisi }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-ink">{{ $proyek->klien?->nama ?? '-' }}</div>
                                <div class="text-xs text-ink-muted">{{ $proyek->klien?->nomor_telepon ?? $proyek->klien?->email }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $isStudio ? 'bg-brand/10 text-brand' : 'bg-highlight/25 text-ink' }}">
                                    {{ $unitName }}
                                </span>
                                <div class="mt-1 text-xs text-ink-muted">
                                    {{ $proyek->paket?->jenisLayanan?->nama ?? '-' }}
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-ink">
                                @if ($proyek->assignedUser)
                                    <div class="font-medium text-ink">{{ $proyek->assignedUser->nama }}</div>
                                    <div class="text-xs uppercase text-ink-muted/70">{{ $proyek->assignedUser->role }}</div>
                                @else
                                    <span class="text-xs italic text-ink-muted/70">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase ring-1 ring-inset {{ $statusBadge }}">
                                    {{ str_replace('_', ' ', $proyek->status) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right font-semibold text-ink">
                                Rp {{ number_format((float) $proyek->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <a href="{{ route('proyek.show', $proyek) }}"
                                    class="inline-flex items-center rounded-lg border border-brand/20 bg-brand/10 px-3 py-1.5 text-xs font-semibold text-brand hover:bg-brand/15">
                                    Detail &amp; Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-ink-muted">
                                Tidak ada proyek yang sesuai dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($proyeks->hasPages())
            <div class="border-t border-ink/10 px-5 py-3">
                {{ $proyeks->links() }}
            </div>
        @endif
    </div>
</div>
