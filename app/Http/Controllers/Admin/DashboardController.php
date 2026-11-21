<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jamaah;
use App\Models\Payment;
use App\Models\JamaahDocument;
use App\Models\Schedule;
use App\Models\DepartureChecklist;
use App\Models\Page;
use App\Models\Package;
use App\Models\Testimonial;
use App\Models\Gallery;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================================
        // 1. STATISTIK UTAMA
        // ==========================================

        $totalJamaahs = Jamaah::count();

        $upcomingSchedules = Schedule::whereDate(
            'departure_date',
            '>=',
            today()
        )->count();

        $pendingPayments = Payment::where(
            'status',
            'pending'
        )->count();

        $unverifiedDocuments = JamaahDocument::where(
            'status',
            '!=',
            'terverifikasi'
        )->count();

        $totalPaid = Payment::where(
            'status',
            'paid'
        )->sum('amount');


        // ==========================================
        // 2. GRAFIK PENDAFTARAN JAMAAH
        // ==========================================

        $registrationData = Jamaah::selectRaw(
            'MONTH(registration_date) as month, COUNT(*) as total'
        )
            ->whereYear('registration_date', now()->year)
            ->groupByRaw('MONTH(registration_date)')
            ->pluck('total', 'month');

        $registrationChart = [];

        for ($month = 1; $month <= 12; $month++) {
            $registrationChart[] = [
                'month' => Carbon::create()
                    ->month($month)
                    ->translatedFormat('M'),
                'total' => (int) ($registrationData[$month] ?? 0),
            ];
        }


        // ==========================================
        // 3. JADWAL KEBERANGKATAN TERDEKAT
        // ==========================================

        $nearestSchedules = Schedule::withCount('groups')
            ->whereDate('departure_date', '>=', today())
            ->orderBy('departure_date')
            ->limit(5)
            ->get();


        // ==========================================
        // 4. MONITORING DOKUMEN
        // ==========================================

        $documentSummary = [
            'total' => JamaahDocument::count(),

            'verified' => JamaahDocument::where(
                'status',
                'terverifikasi'
            )->count(),

            'waiting' => JamaahDocument::where(
                'status',
                'menunggu_verifikasi'
            )->count(),

            'revision' => JamaahDocument::where(
                'status',
                'perlu_perbaikan'
            )->count(),

            'not_uploaded' => JamaahDocument::where(
                'status',
                'belum_diupload'
            )->count(),
        ];


        // ==========================================
        // 5. MONITORING CHECKLIST
        // ==========================================

        $totalChecklist = DepartureChecklist::count();

        $incompleteChecklist = DepartureChecklist::where(
            'status',
            'belum'
        )->count();


        // ==========================================
        // 6. PEMBAYARAN TERBARU
        // ==========================================

        $recentPayments = Payment::with('jamaah')
            ->latest()
            ->limit(5)
            ->get();


        // ==========================================
        // 7. RINGKASAN MANAJEMEN WEBSITE
        // ==========================================

        $websiteStats = [
            'pages' => Page::count(),
            'packages' => Package::count(),
            'testimonials' => Testimonial::count(),
            'galleries' => Gallery::count(),
        ];


        return view('admin.dashboard', compact(
            'totalJamaahs',
            'upcomingSchedules',
            'pendingPayments',
            'unverifiedDocuments',
            'totalPaid',
            'registrationChart',
            'nearestSchedules',
            'documentSummary',
            'totalChecklist',
            'incompleteChecklist',
            'recentPayments',
            'websiteStats'
        ));
    }
}
