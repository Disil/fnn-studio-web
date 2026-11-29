<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Klien;
use App\Models\Pembayaran;
use App\Models\Proyek;
use App\Models\Revisi;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public const STATUSES = [
        'pending',
        'terjadwal',
        'in_progress',
        'revisi',
        'selesai',
        'dibatalkan',
    ];

    public function getKpis(User $user): array
    {
        $proyekAktif = Proyek::query()
            ->visibleTo($user)
            ->whereIn('status', ['in_progress', 'revisi'])
            ->count();

        $startOfWeek = now()->startOfWeek()->toDateString();
        $endOfWeek = now()->endOfWeek()->toDateString();

        $bookingMingguIni = Booking::query()
            ->whereBetween('tanggal_sesi', [$startOfWeek, $endOfWeek])
            ->where('status_kehadiran', '!=', 'batal')
            ->when($user->isFreelance(), function ($query) use ($user) {
                $query->whereHas('proyek', fn ($q) => $q->where('assigned_user_id', $user->id));
            })
            ->count();

        $totalKlien = $user->isFreelance()
            ? Proyek::query()
                ->visibleTo($user)
                ->distinct()
                ->count('klien_id')
            : Klien::count();

        $pendapatanBulanIni = (float) Pembayaran::query()
            ->where('status_pembayaran', 'lunas')
            ->whereYear('tanggal_bayar', now()->year)
            ->whereMonth('tanggal_bayar', now()->month)
            ->when($user->isFreelance(), function ($query) use ($user) {
                $query->whereHas('proyek', fn ($projectQuery) => $projectQuery->where('assigned_user_id', $user->id));
            })
            ->sum('jumlah');

        return [
            'proyek_aktif' => $proyekAktif,
            'booking_minggu_ini' => $bookingMingguIni,
            'total_klien' => $totalKlien,
            'pendapatan_lunas_bulan_ini' => $pendapatanBulanIni,
        ];
    }

    public function getStatusDistributionByUnit(User $user): array
    {
        $emptyCounts = array_fill_keys(self::STATUSES, 0);

        $distribution = [
            'studio' => [
                'label' => 'Raya Kreatif Studio',
                'total' => 0,
                'counts' => $emptyCounts,
            ],
            'innovation' => [
                'label' => 'Raya Kreatif Innovation',
                'total' => 0,
                'counts' => $emptyCounts,
            ],
        ];

        $rows = DB::table('proyek')
            ->join('paket', 'proyek.paket_id', '=', 'paket.id')
            ->join('jenis_layanan', 'paket.jenis_layanan_id', '=', 'jenis_layanan.id')
            ->join('unit_bisnis', 'jenis_layanan.unit_id', '=', 'unit_bisnis.id')
            ->when($user->isFreelance(), fn ($q) => $q->where('proyek.assigned_user_id', $user->id))
            ->select('unit_bisnis.nama_unit', 'proyek.status', DB::raw('COUNT(*) as total'))
            ->groupBy('unit_bisnis.nama_unit', 'proyek.status')
            ->get();

        foreach ($rows as $row) {
            $key = str_contains(strtolower($row->nama_unit), 'studio') ? 'studio' : 'innovation';
            if (array_key_exists($row->status, $distribution[$key]['counts'])) {
                $count = (int) $row->total;
                $distribution[$key]['counts'][$row->status] = $count;
                $distribution[$key]['total'] += $count;
            }
        }

        return $distribution;
    }

    public function getUpcomingBookings(User $user, int $limit = 5): Collection
    {
        return Booking::query()
            ->with(['proyek.klien', 'proyek.paket.jenisLayanan'])
            ->whereDate('tanggal_sesi', '>=', now()->toDateString())
            ->where('status_kehadiran', '!=', 'batal')
            ->when($user->isFreelance(), function ($query) use ($user) {
                $query->whereHas('proyek', fn ($q) => $q->where('assigned_user_id', $user->id));
            })
            ->orderBy('tanggal_sesi')
            ->orderBy('jam_mulai')
            ->limit($limit)
            ->get();
    }

    public function getRecentActivities(User $user, int $limit = 10): Collection
    {
        $activities = collect();

        // 1. Proyek terbaru
        $proyeks = Proyek::query()
            ->visibleTo($user)
            ->with(['klien', 'paket.jenisLayanan.unitBisnis'])
            ->latest('created_at')
            ->limit($limit)
            ->get();

        foreach ($proyeks as $proyek) {
            $activities->push([
                'type' => 'Proyek Baru',
                'title' => "{$proyek->kode_proyek} — {$proyek->judul_proyek}",
                'subtitle' => 'Klien: '.($proyek->klien?->nama ?? '-').' ('.($proyek->paket?->jenisLayanan?->unitBisnis?->nama_unit ?? '-').')',
                'status' => str_replace('_', ' ', $proyek->status),
                'badge_class' => $this->projectBadgeClass($proyek->status),
                'proyek_id' => $proyek->id,
                'timestamp' => $proyek->created_at,
            ]);
        }

        // 2. Submit revisi terbaru
        $revisis = Revisi::query()
            ->with(['proyek.klien', 'submitter'])
            ->when($user->isFreelance(), function ($query) use ($user) {
                $query->whereHas('proyek', fn ($q) => $q->where('assigned_user_id', $user->id));
            })
            ->latest('created_at')
            ->limit($limit)
            ->get();

        foreach ($revisis as $rev) {
            $activities->push([
                'type' => 'Revisi Draft',
                'title' => ($rev->proyek?->kode_proyek ?? '-')." — Revisi #{$rev->revisi_ke}",
                'subtitle' => 'Diunggah oleh '.($rev->submitter?->nama ?? 'Kru').' untuk '.($rev->proyek?->klien?->nama ?? '-'),
                'status' => str_replace('_', ' ', $rev->status_revisi),
                'badge_class' => match ($rev->status_revisi) {
                    'disetujui' => 'bg-emerald-100 text-emerald-800',
                    'perlu_perbaikan' => 'bg-rose-100 text-rose-800',
                    default => 'bg-amber-100 text-amber-800',
                },
                'proyek_id' => $rev->proyek_id,
                'timestamp' => $rev->created_at,
            ]);
        }

        // 3. Pembayaran lunas terbaru (hanya owner & staff)
        if ($user->isOwner() || $user->isStaff()) {
            $pembayarans = Pembayaran::query()
                ->with(['proyek.klien'])
                ->where('status_pembayaran', 'lunas')
                ->latest('tanggal_bayar')
                ->limit($limit)
                ->get();

            foreach ($pembayarans as $bayar) {
                $nominal = number_format((float) $bayar->jumlah, 0, ',', '.');
                $activities->push([
                    'type' => 'Pembayaran Lunas',
                    'title' => "{$bayar->nomor_invoice} — Rp {$nominal}",
                    'subtitle' => ($bayar->proyek?->kode_proyek ?? '-').' ('.($bayar->proyek?->klien?->nama ?? '-').')',
                    'status' => 'lunas',
                    'badge_class' => 'bg-emerald-100 text-emerald-800',
                    'proyek_id' => $bayar->proyek_id,
                    'timestamp' => $bayar->tanggal_bayar ?? $bayar->updated_at,
                ]);
            }
        }

        return $activities
            ->sortByDesc('timestamp')
            ->take($limit)
            ->values();
    }

    protected function projectBadgeClass(string $status): string
    {
        return match ($status) {
            'pending' => 'bg-amber-100 text-amber-800',
            'terjadwal' => 'bg-sky-100 text-sky-800',
            'in_progress' => 'bg-indigo-100 text-indigo-800',
            'revisi' => 'bg-purple-100 text-purple-800',
            'selesai' => 'bg-emerald-100 text-emerald-800',
            'dibatalkan' => 'bg-rose-100 text-rose-800',
            default => 'bg-slate-100 text-slate-700',
        };
    }
}
