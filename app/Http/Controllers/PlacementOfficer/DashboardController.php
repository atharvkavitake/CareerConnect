<?php

namespace App\Http\Controllers\PlacementOfficer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\Job;
use App\Models\Offer;
use App\Models\PlacementDrive;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $totalStudents = StudentProfile::count();
        $eligibleStudents = StudentProfile::where('is_placement_eligible', true)->count();
        $placedStudents = StudentProfile::where('placement_status', 'placed')->count();
        $optedOutStudents = StudentProfile::where('placement_status', 'opted_out')->count();
        $unplacedStudents = max(0, $totalStudents - $placedStudents - $optedOutStudents);

        $selectedStudents = StudentProfile::where(function ($q) {
            $q->where('placement_status', 'placed')
                ->orWhereHas('applications', fn ($aq) => $aq->whereIn('status', ['selected', 'offered']));
        })->count();
        $placementRate = $eligibleStudents > 0 ? round(($placedStudents / $eligibleStudents) * 100, 1) : 0;

        $totalCompanies = Company::count();
        $verifiedCompanies = Company::where('verification_status', 'approved')->where('is_suspended', false)->count();
        $pendingCompanies = Company::where('verification_status', 'pending')->count();
        $activeJobs = Job::where('status', 'published')->where('moderation_status', 'approved')->count();
        $totalDrives = PlacementDrive::count();
        $upcomingDrives = PlacementDrive::whereIn('status', ['upcoming', 'ongoing'])->count();
        $totalApplications = Application::where('status', '!=', 'withdrawn')->count();
        $acceptedOffers = Offer::where('status', 'accepted')->count();

        // 1. Department-wise placements
        $departmentStats = StudentProfile::select(
            DB::raw("COALESCE(NULLIF(department, ''), 'Unspecified') as department_name"),
            DB::raw('COUNT(*) as total_students'),
            DB::raw("SUM(CASE WHEN placement_status = 'placed' THEN 1 ELSE 0 END) as placed_count")
        )
            ->groupBy('department_name')
            ->orderByDesc('total_students')
            ->take(6)
            ->get();

        // 2. Monthly placement & application trends (last 6 months)
        $monthlyTrends = collect();
        for ($m = 5; $m >= 0; $m--) {
            $start = now()->subMonths($m)->startOfMonth();
            $end = now()->subMonths($m)->endOfMonth();
            $monthlyTrends->push([
                'label' => $start->format('M Y'),
                'applications' => Application::whereBetween('created_at', [$start, $end])->count(),
                'offers' => Offer::whereBetween('created_at', [$start, $end])->count(),
            ]);
        }

        // 3. Company-wise hiring (top 6 by accepted/total offers)
        $companyHiring = Company::withCount([
            'offers as total_offers_count',
            'offers as accepted_offers_count' => fn ($q) => $q->where('status', 'accepted'),
        ])
            ->where('verification_status', 'approved')
            ->orderByDesc('accepted_offers_count')
            ->orderByDesc('total_offers_count')
            ->take(6)
            ->get();

        // 4. Application status distribution
        $statusDistribution = Application::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // 5. Student placement statistics
        $studentPlacementSummary = [
            'placed' => $placedStudents,
            'unplaced' => $unplacedStudents,
            'opted_out' => $optedOutStudents,
        ];

        // 6. Salary package distribution (based on offers)
        $allPackages = Offer::pluck('salary_package');
        $packageDistribution = [
            'Under 4 LPA' => $allPackages->filter(fn ($p) => (float) $p < 400000)->count(),
            '4 - 6 LPA' => $allPackages->filter(fn ($p) => (float) $p >= 400000 && (float) $p < 600000)->count(),
            '6 - 10 LPA' => $allPackages->filter(fn ($p) => (float) $p >= 600000 && (float) $p < 1000000)->count(),
            '10+ LPA' => $allPackages->filter(fn ($p) => (float) $p >= 1000000)->count(),
        ];

        $companiesQueue = Company::where('verification_status', 'pending')->latest()->take(5)->get();
        $recentDrives = PlacementDrive::withCount('registrations')->orderBy('drive_date')->take(5)->get();

        return view('dashboards.placement-officer.index', compact(
            'totalStudents',
            'eligibleStudents',
            'placedStudents',
            'selectedStudents',
            'placementRate',
            'totalCompanies',
            'verifiedCompanies',
            'pendingCompanies',
            'activeJobs',
            'totalDrives',
            'upcomingDrives',
            'totalApplications',
            'acceptedOffers',
            'departmentStats',
            'monthlyTrends',
            'companyHiring',
            'statusDistribution',
            'studentPlacementSummary',
            'packageDistribution',
            'companiesQueue',
            'recentDrives'
        ));
    }
}
