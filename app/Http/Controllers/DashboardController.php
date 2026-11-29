<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(DashboardService $dashboardService): View
    {
        $user = auth()->user();

        return view('dashboard', [
            'kpis' => $dashboardService->getKpis($user),
            'distribution' => $dashboardService->getStatusDistributionByUnit($user),
            'upcomingBookings' => $dashboardService->getUpcomingBookings($user, 5),
            'recentActivities' => $dashboardService->getRecentActivities($user, 10),
        ]);
    }
}
