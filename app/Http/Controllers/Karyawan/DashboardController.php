<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Jamaah;
use App\Models\Prospect;
use App\Models\ProspectFollowUp;
use App\Models\Schedule;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {

        $totalProspects = Prospect::count();

        $newProspects = Prospect::where('status', 'baru')->count();

        $totalFollowUps = ProspectFollowUp::count();

        $followUpsToday = ProspectFollowUp::whereDate(
            'activity_at',
            today()
        )->count();

        $totalJamaahs = Jamaah::count();

        $prospectStatusSummary = [
            'baru' => Prospect::where('status', 'baru')->count(),
            'dihubungi' => Prospect::where('status', 'dihubungi')->count(),
            'follow_up' => Prospect::where('status', 'follow_up')->count(),
            'tertarik' => Prospect::where('status', 'tertarik')->count(),
            'mendaftar' => Prospect::where('status', 'mendaftar')->count(),
            'tidak_tertarik' => Prospect::where('status', 'tidak_tertarik')->count(),
        ];

        $startMonth = now()->startOfMonth()->subMonths(5);

        $monthlyRegistrations = Prospect::query()
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->where('created_at', '>=', $startMonth)
            ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
            ->pluck('total', 'month');

        $registrationChart = [];

        for ($i = 0; $i < 6; $i++) {
            $month = $startMonth->copy()->addMonths($i);
            $monthKey = $month->format('Y-m');

            $registrationChart[] = [
                'month' => $month->translatedFormat('M'),
                'total' => (int) ($monthlyRegistrations[$monthKey] ?? 0),
            ];
        }

        $followUpTasks = Prospect::with(['package', 'pic'])
            ->whereNotNull('next_follow_up_at')
            ->orderBy('next_follow_up_at')
            ->limit(6)
            ->get();

        $recentFollowUps = ProspectFollowUp::with([
            'prospect',
            'user',
        ])
            ->orderByDesc('activity_at')
            ->limit(6)
            ->get();

        $recentProspects = Prospect::with([
            'package',
            'pic',
        ])
            ->latest()
            ->limit(5)
            ->get();

        $upcomingSchedules = Schedule::withCount('groups')
            ->where('status', 'published')
            ->where('is_visible', true)
            ->whereDate('departure_date', '>=', today())
            ->orderBy('departure_date')
            ->limit(5)
            ->get();

        $totalUpcomingSchedules = Schedule::query()
            ->where('status', 'published')
            ->where('is_visible', true)
            ->whereDate('departure_date', '>=', today())
            ->count();

        return view('dashboard.karyawan', compact(
            'totalProspects',
            'newProspects',
            'totalFollowUps',
            'followUpsToday',
            'totalJamaahs',
            'prospectStatusSummary',
            'registrationChart',
            'followUpTasks',
            'recentFollowUps',
            'recentProspects',
            'upcomingSchedules',
            'totalUpcomingSchedules'
        ));
    }
}
