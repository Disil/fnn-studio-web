@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Ringkasan Operasional & Analitik')

@section('content')
    <div class="space-y-6">
        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Proyek Aktif</div>
                <div class="mt-2 text-3xl font-bold text-indigo-600">{{ $kpis['proyek_aktif'] }}</div>
                <div class="mt-1 text-xs text-slate-500">Status In Progress &amp; Revisi</div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Booking Minggu Ini</div>
                <div class="mt-2 text-3xl font-bold text-cyan-600">{{ $kpis['booking_minggu_ini'] }}</div>
                <div class="mt-1 text-xs text-slate-500">Sesi foto terjadwal pekan ini</div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Klien</div>
                <div class="mt-2 text-3xl font-bold text-slate-900">{{ $kpis['total_klien'] }}</div>
                <div class="mt-1 text-xs text-slate-500">Klien terdaftar di database</div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pendapatan Lunas (Bulan Ini)</div>
                <div class="mt-2 text-2xl font-bold text-emerald-600">
                    Rp {{ number_format($kpis['pendapatan_lunas_bulan_ini'], 0, ',', '.') }}
                </div>
                <div class="mt-1 text-xs text-slate-500">Pembayaran terverifikasi lunas</div>
            </div>
        </div>

        {{-- Middle Row: Status Distribution (Studio vs Innovation) + Upcoming Bookings --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Distribusi Status Proyek --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs lg:col-span-5">
                <h3 class="text-base font-bold text-slate-900">Distribusi Status Proyek</h3>
                <p class="text-xs text-slate-500">Perbandingan unit Raya Kreatif Studio vs Innovation.</p>

                <div class="mt-4 space-y-5">
                    @foreach (['studio', 'innovation'] as $unitKey)
                        @php
                            $unit = $distribution[$unitKey];
                            $total = max(1, $unit['total']);
                        @endphp
                        <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-bold text-slate-800">{{ $unit['label'] }}</span>
                                <span class="rounded-full bg-white px-2.5 py-0.5 text-xs font-semibold text-slate-700 shadow-2xs">
                                    {{ $unit['total'] }} Proyek
                                </span>
                            </div>
                            <div class="mt-3 grid grid-cols-3 gap-2 text-xs">
                                @foreach ($unit['counts'] as $statusName => $count)
                                    <div class="flex items-center justify-between rounded-md bg-white px-2.5 py-1.5">
                                        <span class="capitalize text-slate-600">{{ str_replace('_', ' ', $statusName) }}</span>
                                        <span class="font-bold text-slate-900">{{ $count }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Upcoming Bookings --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs lg:col-span-7">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Upcoming Bookings Terdekat</h3>
                        <p class="text-xs text-slate-500">Jadwal sesi studio mulai hari ini ke depan.</p>
                    </div>
                    @if (auth()->user()->isOwner() || auth()->user()->isStaff())
                        <a href="{{ route('booking.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                            Lihat Semua &rarr;
                        </a>
                    @endif
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-3 py-2.5">Tanggal &amp; Jam</th>
                                <th class="px-3 py-2.5">Proyek &amp; Klien</th>
                                <th class="px-3 py-2.5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($upcomingBookings as $booking)
                                <tr>
                                    <td class="whitespace-nowrap px-3 py-2.5">
                                        <div class="font-semibold text-slate-900">{{ $booking->tanggal_sesi->format('d M Y') }}</div>
                                        <div class="text-xs text-slate-500">
                                            {{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}
                                        </div>
                                    </td>
                                    <td class="px-3 py-2.5">
                                        @if ($booking->proyek)
                                            <a href="{{ route('proyek.show', $booking->proyek) }}" class="font-semibold text-indigo-600 hover:underline">
                                                {{ $booking->proyek->kode_proyek }}
                                            </a>
                                            <div class="text-xs text-slate-700">{{ $booking->proyek->klien?->nama }}</div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2.5">
                                        <span class="rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold uppercase text-sky-800">
                                            {{ $booking->status_kehadiran }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-3 py-6 text-center text-sm text-slate-500">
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
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <h3 class="text-base font-bold text-slate-900">10 Aktivitas Terbaru</h3>
            <p class="text-xs text-slate-500">Gabungan aktivitas proyek baru, unggah revisi, dan pembayaran lunas.</p>

            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-2.5">Tipe</th>
                            <th class="px-4 py-2.5">Aktivitas</th>
                            <th class="px-4 py-2.5">Status</th>
                            <th class="px-4 py-2.5 text-right">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentActivities as $activity)
                            <tr class="hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-4 py-3 text-xs font-semibold text-slate-600">
                                    {{ $activity['type'] }}
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('proyek.show', $activity['proyek_id']) }}" class="font-semibold text-slate-900 hover:text-indigo-600">
                                        {{ $activity['title'] }}
                                    </a>
                                    <div class="text-xs text-slate-500">{{ $activity['subtitle'] }}</div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $activity['badge_class'] }}">
                                        {{ $activity['status'] }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right text-xs text-slate-500">
                                    {{ $activity['timestamp']?->diffForHumans() ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-sm text-slate-500">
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
