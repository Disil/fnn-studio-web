@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Ringkasan Operasional & Analitik')

@section('content')
    <div class="space-y-6">
        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-ink/10 bg-white p-5 shadow-xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Proyek Aktif</div>
                <div class="mt-2 text-3xl font-bold text-brand">{{ $kpis['proyek_aktif'] }}</div>
                <div class="mt-1 text-xs text-ink-muted">Status In Progress &amp; Revisi</div>
            </div>

            <div class="rounded-xl border border-ink/10 bg-white p-5 shadow-xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Booking Minggu Ini</div>
                <div class="mt-2 text-3xl font-bold text-brand">{{ $kpis['booking_minggu_ini'] }}</div>
                <div class="mt-1 text-xs text-ink-muted">Sesi foto terjadwal pekan ini</div>
            </div>

            <div class="rounded-xl border border-ink/10 bg-white p-5 shadow-xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Total Klien</div>
                <div class="mt-2 text-3xl font-bold text-ink">{{ $kpis['total_klien'] }}</div>
                <div class="mt-1 text-xs text-ink-muted">Klien terdaftar di database</div>
            </div>

            <div class="rounded-xl border border-ink/10 bg-white p-5 shadow-xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Pendapatan Lunas (Bulan Ini)</div>
                <div class="mt-2 text-2xl font-bold text-success">
                    Rp {{ number_format($kpis['pendapatan_lunas_bulan_ini'], 0, ',', '.') }}
                </div>
                <div class="mt-1 text-xs text-ink-muted">Pembayaran terverifikasi lunas</div>
            </div>
        </div>

        {{-- Middle Row: Status Distribution (Studio vs Innovation) + Upcoming Bookings --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Distribusi Status Proyek --}}
            <div class="rounded-xl border border-ink/10 bg-white p-5 shadow-xs lg:col-span-5">
                <h3 class="text-base font-bold text-ink">Distribusi Status Proyek</h3>
                <p class="text-xs text-ink-muted">Perbandingan unit Raya Kreatif Studio vs Innovation.</p>

                <div class="mt-4 space-y-5">
                    @foreach (['studio', 'innovation'] as $unitKey)
                        @php
                            $unit = $distribution[$unitKey];
                            $total = max(1, $unit['total']);
                        @endphp
                        <div class="rounded-lg border border-ink/5 bg-surface/70 p-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-bold text-ink">{{ $unit['label'] }}</span>
                                <span class="rounded-full bg-white px-2.5 py-0.5 text-xs font-semibold text-ink shadow-2xs">
                                    {{ $unit['total'] }} Proyek
                                </span>
                            </div>
                            <div class="mt-3 grid grid-cols-3 gap-2 text-xs">
                                @foreach ($unit['counts'] as $statusName => $count)
                                    <div class="flex items-center justify-between rounded-md bg-white px-2.5 py-1.5">
                                        <span class="capitalize text-ink-muted">{{ str_replace('_', ' ', $statusName) }}</span>
                                        <span class="font-bold text-ink">{{ $count }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Upcoming Bookings --}}
            <div class="rounded-xl border border-ink/10 bg-white p-5 shadow-xs lg:col-span-7">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-ink">Upcoming Bookings Terdekat</h3>
                        <p class="text-xs text-ink-muted">Jadwal sesi studio mulai hari ini ke depan.</p>
                    </div>
                    @if (auth()->user()->isOwner() || auth()->user()->isStaff())
                        <a href="{{ route('booking.index') }}" class="text-xs font-semibold text-brand hover:underline">
                            Lihat Semua &rarr;
                        </a>
                    @endif
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-ink/10 text-left text-sm">
                        <thead class="bg-surface text-xs font-semibold uppercase text-ink-muted">
                            <tr>
                                <th class="px-3 py-2.5">Tanggal &amp; Jam</th>
                                <th class="px-3 py-2.5">Proyek &amp; Klien</th>
                                <th class="px-3 py-2.5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink/5">
                            @forelse ($upcomingBookings as $booking)
                                <tr>
                                    <td class="whitespace-nowrap px-3 py-2.5">
                                        <div class="font-semibold text-ink">{{ $booking->tanggal_sesi->format('d M Y') }}</div>
                                        <div class="text-xs text-ink-muted">
                                            {{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}
                                        </div>
                                    </td>
                                    <td class="px-3 py-2.5">
                                        @if ($booking->proyek)
                                            <a href="{{ route('proyek.show', $booking->proyek) }}" class="font-semibold text-brand hover:underline">
                                                {{ $booking->proyek->kode_proyek }}
                                            </a>
                                            <div class="text-xs text-ink">{{ $booking->proyek->klien?->nama }}</div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2.5">
                                        <span class="rounded-full bg-brand/10 px-2.5 py-0.5 text-xs font-semibold uppercase text-brand">
                                            {{ $booking->status_kehadiran }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-3 py-6 text-center text-sm text-ink-muted">
                                        Tidak ada jadwal booking mendatang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Bottom Row: 10 Aktivitas Terbaru --}}
        <div class="rounded-xl border border-ink/10 bg-white p-5 shadow-xs">
            <h3 class="text-base font-bold text-ink">10 Aktivitas Terbaru</h3>
            <p class="text-xs text-ink-muted">Gabungan aktivitas proyek baru, unggah revisi, dan pembayaran lunas.</p>

            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-ink/10 text-left text-sm">
                    <thead class="bg-surface text-xs font-semibold uppercase text-ink-muted">
                        <tr>
                            <th class="px-4 py-2.5">Tipe</th>
                            <th class="px-4 py-2.5">Aktivitas</th>
                            <th class="px-4 py-2.5">Status</th>
                            <th class="px-4 py-2.5 text-right">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink/5">
                        @forelse ($recentActivities as $activity)
                            <tr class="hover:bg-surface/70">
                                <td class="whitespace-nowrap px-4 py-3 text-xs font-semibold text-ink-muted">
                                    {{ $activity['type'] }}
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('proyek.show', $activity['proyek_id']) }}" class="font-semibold text-ink hover:text-brand">
                                        {{ $activity['title'] }}
                                    </a>
                                    <div class="text-xs text-ink-muted">{{ $activity['subtitle'] }}</div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $activity['badge_class'] }}">
                                        {{ $activity['status'] }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right text-xs text-ink-muted">
                                    {{ $activity['timestamp']?->diffForHumans() ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-sm text-ink-muted">
                                    Belum ada aktivitas tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
