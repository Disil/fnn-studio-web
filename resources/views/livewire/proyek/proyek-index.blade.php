<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">
                {{ $isFreelance ? 'Tugas Proyek Saya' : 'Manajemen Proyek' }}
            </h2>
            <p class="mt-0.5 text-sm text-slate-500">
                {{ $isFreelance
                    ? 'Daftar proyek yang ditugaskan kepada Anda.'
                    : 'Pantau seluruh proyek Studio & Innovation, penugasan kru, jadwal, revisi, dan pembayaran.' }}
            </p>
        </div>
        @if (!$isFreelance)
            <a href="{{ route('order.create') }}" target="_blank"
                class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">
                + Form Order Baru
            </a>
        @endif
    </div>

    {{-- Filters --}}
    <div class="grid grid-cols-1 gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-xs md:grid-cols-12">
        <div class="md:col-span-5">
            <label class="mb-1 block text-xs font-medium text-slate-600">Cari Kode / Judul / Klien</label>
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari PRJ-..., judul proyek, atau nama klien..."
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
        </div>

        <div class="md:col-span-3">
            <label class="mb-1 block text-xs font-medium text-slate-600">Unit Bisnis</label>
            <select wire:model.live="filterUnit"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                <option value="">Semua Unit Bisnis</option>
                @foreach ($units as $unit)
                    <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-3">
            <label class="mb-1 block text-xs font-medium text-slate-600">Status Proyek</label>
            <select wire:model.live="filterStatus"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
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
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Reset
            </button>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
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
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($proyeks as $proyek)
                        @php
                            $unitName = $proyek->paket?->jenisLayanan?->unitBisnis?->nama_unit ?? '-';
                            $isStudio = str_contains(strtolower($unitName), 'studio');

                            $statusBadge = match ($proyek->status) {
                                'pending' => 'bg-amber-100 text-amber-800 ring-amber-600/20',
                                'terjadwal' => 'bg-sky-100 text-sky-800 ring-sky-600/20',
                                'in_progress' => 'bg-indigo-100 text-indigo-800 ring-indigo-600/20',
                                'revisi' => 'bg-purple-100 text-purple-800 ring-purple-600/20',
                                'selesai' => 'bg-emerald-100 text-emerald-800 ring-emerald-600/20',
                                'dibatalkan' => 'bg-rose-100 text-rose-800 ring-rose-600/20',
                                default => 'bg-slate-100 text-slate-700 ring-slate-600/20',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <div class="font-mono text-xs font-semibold text-indigo-600">
                                    {{ $proyek->kode_proyek }}
                                </div>
                                <div class="font-semibold text-slate-900">{{ $proyek->judul_proyek }}</div>
                                @if ($isStudio && $proyek->booking)
                                    <div class="mt-0.5 text-xs text-slate-500">
                                        Sesi: {{ $proyek->booking->tanggal_sesi->format('d M Y') }}
                                        ({{ substr($proyek->booking->jam_mulai, 0, 5) }} - {{ substr($proyek->booking->jam_selesai, 0, 5) }})
                                    </div>
                                @elseif (!$isStudio && $proyek->tenggat_waktu)
                                    <div class="mt-0.5 text-xs text-slate-500">
                                        Deadline: {{ $proyek->tenggat_waktu->format('d M Y') }} &bull; Revisi: {{ $proyek->revisi_count }}/{{ $proyek->maks_revisi }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-slate-900">{{ $proyek->klien?->nama ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $proyek->klien?->nomor_telepon ?? $proyek->klien?->email }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $isStudio ? 'bg-cyan-50 text-cyan-700' : 'bg-fuchsia-50 text-fuchsia-700' }}">
                                    {{ $unitName }}
                                </span>
                                <div class="mt-1 text-xs text-slate-600">
                                    {{ $proyek->paket?->jenisLayanan?->nama ?? '-' }}
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-700">
                                @if ($proyek->assignedUser)
                                    <div class="font-medium text-slate-900">{{ $proyek->assignedUser->nama }}</div>
                                    <div class="text-xs uppercase text-slate-400">{{ $proyek->assignedUser->role }}</div>
                                @else
                                    <span class="text-xs italic text-slate-400">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase ring-1 ring-inset {{ $statusBadge }}">
                                    {{ str_replace('_', ' ', $proyek->status) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right font-semibold text-slate-900">
                                Rp {{ number_format((float) $proyek->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <a href="{{ route('proyek.show', $proyek) }}"
                                    class="inline-flex items-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">
                                    Detail &amp; Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                                Tidak ada proyek yang sesuai dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($proyeks->hasPages())
            <div class="border-t border-slate-200 px-5 py-3">
                {{ $proyeks->links() }}
            </div>
        @endif
    </div>
</div>
