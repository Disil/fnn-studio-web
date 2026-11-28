<?php

namespace App\Http\Controllers;

use App\Models\Deliverable;
use App\Models\Kendala;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectRevision;
use App\Models\ProjectTahapan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $metrics = match ($user->role) {
            'owner', 'staff' => $this->managementMetrics($user),
            'freelancer' => $this->freelancerMetrics($user),
            'klien' => $this->clientMetrics($user),
            default => abort(403),
        };

        $roleLabels = [
            'owner' => 'Owner',
            'staff' => 'Staff',
            'freelancer' => 'Freelancer',
            'klien' => 'Klien',
        ];

        return view('dashboard', [
            'metrics' => $metrics,
            'roleLabel' => $roleLabels[$user->role],
            'user' => $user,
        ]);
    }

    /**
     * @return list<array{label: string, value: int|float|string, description: string, format: string}>
     */
    private function managementMetrics(User $user): array
    {
        $projects = Project::query()->visibleTo($user);

        return [
            [
                'label' => 'Total projek',
                'value' => (clone $projects)->count(),
                'description' => 'Projek dalam cakupan akses Anda',
                'format' => 'number',
            ],
            [
                'label' => 'Projek aktif',
                'value' => (clone $projects)
                    ->whereNotIn('status', ['selesai', 'dibatalkan'])
                    ->count(),
                'description' => 'Belum selesai atau dibatalkan',
                'format' => 'number',
            ],
            [
                'label' => 'Menunggu konfirmasi',
                'value' => (clone $projects)
                    ->where('status', 'menunggu_konfirmasi')
                    ->count(),
                'description' => 'Memerlukan tindak lanjut awal',
                'format' => 'number',
            ],
            [
                'label' => 'Pembayaran bulan ini',
                'value' => Payment::query()
                    ->visibleTo($user)
                    ->whereBetween('tanggal_bayar', [
                        now()->startOfMonth()->toDateString(),
                        now()->endOfMonth()->toDateString(),
                    ])
                    ->sum('jumlah'),
                'description' => 'Pembayaran yang tercatat bulan ini',
                'format' => 'currency',
            ],
        ];
    }

    /**
     * @return list<array{label: string, value: int, description: string, format: string}>
     */
    private function freelancerMetrics(User $user): array
    {
        return [
            [
                'label' => 'Projek aktif',
                'value' => Project::query()
                    ->visibleTo($user)
                    ->whereNotIn('status', ['selesai', 'dibatalkan'])
                    ->count(),
                'description' => 'Projek yang ditugaskan kepada Anda',
                'format' => 'number',
            ],
            [
                'label' => 'Tahapan tersisa',
                'value' => ProjectTahapan::query()
                    ->where('selesai', false)
                    ->whereIn('project_id', Project::query()->visibleTo($user)->select('project.id'))
                    ->count(),
                'description' => 'Tahapan projek yang belum selesai',
                'format' => 'number',
            ],
            [
                'label' => 'Revisi terbuka',
                'value' => ProjectRevision::query()
                    ->where('status', 'terbuka')
                    ->whereIn('project_id', Project::query()->visibleTo($user)->select('project.id'))
                    ->count(),
                'description' => 'Revisi pada projek yang ditugaskan',
                'format' => 'number',
            ],
            [
                'label' => 'Kendala terbuka',
                'value' => Kendala::query()
                    ->where('status', 'terbuka')
                    ->whereIn('project_id', Project::query()->visibleTo($user)->select('project.id'))
                    ->count(),
                'description' => 'Kendala yang masih perlu ditangani',
                'format' => 'number',
            ],
        ];
    }

    /**
     * @return list<array{label: string, value: int, description: string, format: string}>
     */
    private function clientMetrics(User $user): array
    {
        $projects = Project::query()->visibleTo($user);

        return [
            [
                'label' => 'Projek saya',
                'value' => (clone $projects)->count(),
                'description' => 'Projek yang terhubung ke akun Anda',
                'format' => 'number',
            ],
            [
                'label' => 'Projek berjalan',
                'value' => (clone $projects)
                    ->whereNotIn('status', ['selesai', 'dibatalkan'])
                    ->count(),
                'description' => 'Projek yang belum selesai',
                'format' => 'number',
            ],
            [
                'label' => 'Deliverable tersedia',
                'value' => Deliverable::query()
                    ->visibleTo($user)
                    ->count(),
                'description' => 'Hasil yang telah dibagikan kepada Anda',
                'format' => 'number',
            ],
        ];
    }
}
