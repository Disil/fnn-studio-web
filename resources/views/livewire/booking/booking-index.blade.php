<div class="space-y-6">
    <div>
        <h2 class="text-xl font-bold text-ink">Jadwal Booking Studio</h2>
        <p class="mt-0.5 text-sm text-ink-muted">Daftar seluruh jadwal sesi fotografi Raya Kreatif Studio.</p>
    </div>

    {{-- Filters --}}
    <div class="grid grid-cols-1 gap-4 rounded-xl border border-ink/10 bg-white p-4 shadow-xs md:grid-cols-12">
        <div class="md:col-span-8">
            <label class="mb-1 block text-xs font-medium text-ink-muted">Cari Kode Proyek / Judul / Klien</label>
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari PRJ-..., judul proyek, atau nama klien..."
                class="w-full rounded-lg border border-ink/20 px-3.5 py-2 text-sm text-ink placeholder-ink-muted/60 focus:border-brand focus:outline-none">
        </div>
        <div class="md:col-span-4">
            <label class="mb-1 block text-xs font-medium text-ink-muted">Status Kehadiran</label>
            <select wire:model.live="filterStatus"
                class="w-full rounded-lg border border-ink/20 px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none">
                <option value="">Semua Status</option>
                <option value="dijadwalkan">Dijadwalkan</option>
                <option value="berlangsung">Berlangsung</option>
                <option value="hadir">Hadir</option>
                <option value="reschedule">Reschedule</option>
                <option value="batal">Batal</option>
            </select>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-ink/10 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ink/10 text-left text-sm">
                <thead class="bg-surface text-xs font-semibold uppercase tracking-wider text-ink-muted">
                    <tr>
                        <th class="px-5 py-3">Tanggal &amp; Jam Sesi</th>
                        <th class="px-5 py-3">Proyek &amp; Layanan</th>
                        <th class="px-5 py-3">Klien</th>
                        <th class="px-5 py-3">Lokasi</th>
                        <th class="px-5 py-3">Status Kehadiran</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink/5 bg-white">
                    @forelse ($bookings as $booking)
                        @php
                            $badge = match ($booking->status_kehadiran) {
                                'dijadwalkan' => 'bg-brand/10 text-brand',
                                'berlangsung' => 'bg-brand text-white',
                                'hadir' => 'bg-success/10 text-success',
                                'reschedule' => 'bg-highlight/30 text-ink',
                                'batal' => 'bg-accent/10 text-accent',
                                default => 'bg-ink/5 text-ink-muted',
                            };
                        @endphp
                        <tr class="hover:bg-surface/70">
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <div class="font-semibold text-ink">{{ $booking->tanggal_sesi->format('d M Y') }}</div>
                                <div class="text-xs text-ink-muted">
                                    {{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-mono text-xs font-semibold text-brand">{{ $booking->proyek?->kode_proyek }}</div>
                                <div class="font-medium text-ink">{{ $booking->proyek?->judul_proyek }}</div>
                                <div class="text-xs text-ink-muted">{{ $booking->proyek?->paket?->jenisLayanan?->nama }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-ink">{{ $booking->proyek?->klien?->nama }}</div>
                                <div class="text-xs text-ink-muted">{{ $booking->proyek?->klien?->nomor_telepon ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-ink-muted">{{ $booking->lokasi_sesi }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $badge }}">
                                    {{ $booking->status_kehadiran }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                @if ($booking->proyek)
                                    <a href="{{ route('proyek.show', $booking->proyek) }}"
                                        class="rounded-lg border border-brand/20 bg-brand/10 px-3 py-1.5 text-xs font-semibold text-brand hover:bg-brand/15">
                                        Kelola Sesi
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-ink-muted">
                                Belum ada jadwal booking studio.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($bookings->hasPages())
            <div class="border-t border-ink/10 px-5 py-3">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>
