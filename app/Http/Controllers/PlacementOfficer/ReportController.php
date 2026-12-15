<?php

namespace App\Http\Controllers\PlacementOfficer;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Offer;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function gatherStats(): array
    {
        $totalRegistered = StudentProfile::count();
        $eligibleStudents = StudentProfile::where('is_placement_eligible', true)->count();
        $placedStudents = StudentProfile::where('placement_status', 'placed')->count();
        $unplacedStudents = max(0, $eligibleStudents - $placedStudents);
        $placementPercentage = $eligibleStudents > 0 ? round(($placedStudents / $eligibleStudents) * 100, 2) : 0;

        $acceptedOffersQuery = Offer::where('status', 'accepted');
        $averagePackage = (float) ($acceptedOffersQuery->avg('salary_package') ?? 0);
        $highestPackage = (float) ($acceptedOffersQuery->max('salary_package') ?? 0);

        $departmentStats = StudentProfile::select(
            DB::raw("COALESCE(NULLIF(department, ''), 'Unspecified') as department_name"),
            DB::raw('COUNT(*) as total_students'),
            DB::raw('SUM(CASE WHEN is_placement_eligible = 1 THEN 1 ELSE 0 END) as eligible_count'),
            DB::raw("SUM(CASE WHEN placement_status = 'placed' THEN 1 ELSE 0 END) as placed_count")
        )
            ->groupBy('department_name')
            ->orderBy('department_name')
            ->get();

        $companyStats = Company::withCount([
            'jobs',
            'applications',
            'offers as total_offers_count',
            'offers as accepted_offers_count' => fn ($q) => $q->where('status', 'accepted'),
        ])
            ->withMax(['offers as max_package' => fn ($q) => $q->where('status', 'accepted')], 'salary_package')
            ->where('verification_status', 'approved')
            ->orderByDesc('accepted_offers_count')
            ->get();

        $placedRecords = Offer::with(['studentProfile.user', 'company'])
            ->where('status', 'accepted')
            ->latest('responded_at')
            ->get();

        return compact(
            'totalRegistered',
            'eligibleStudents',
            'placedStudents',
            'unplacedStudents',
            'placementPercentage',
            'averagePackage',
            'highestPackage',
            'departmentStats',
            'companyStats',
            'placedRecords'
        );
    }

    public function index()
    {
        return view('dashboards.placement-officer.reports', $this->gatherStats());
    }

    public function exportCsv(): StreamedResponse
    {
        $data = $this->gatherStats();

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');

            fputcsv($out, ['CareerConnect Campus Placement Report']);
            fputcsv($out, ['Generated At', now()->format('Y-m-d H:i:s')]);
            fputcsv($out, ['Total Registered Students', $data['totalRegistered']]);
            fputcsv($out, ['Eligible Students', $data['eligibleStudents']]);
            fputcsv($out, ['Placed Students', $data['placedStudents']]);
            fputcsv($out, ['Not Placed (Eligible)', $data['unplacedStudents']]);
            fputcsv($out, ['Placement Percentage (%)', $data['placementPercentage']]);
            fputcsv($out, ['Average Package (INR)', number_format($data['averagePackage'], 2, '.', '')]);
            fputcsv($out, ['Highest Package (INR)', number_format($data['highestPackage'], 2, '.', '')]);
            fputcsv($out, []);

            fputcsv($out, ['Department-Wise Statistics']);
            fputcsv($out, ['Department', 'Total Students', 'Eligible', 'Placed', 'Placement %']);
            foreach ($data['departmentStats'] as $row) {
                $pct = $row->eligible_count > 0 ? round(($row->placed_count / $row->eligible_count) * 100, 2) : 0;
                fputcsv($out, [$row->department_name, $row->total_students, $row->eligible_count, $row->placed_count, $pct]);
            }
            fputcsv($out, []);

            fputcsv($out, ['Company-Wise Statistics']);
            fputcsv($out, ['Company', 'Jobs Posted', 'Applications', 'Offers Issued', 'Accepted Offers', 'Highest Package']);
            foreach ($data['companyStats'] as $comp) {
                fputcsv($out, [
                    $comp->name,
                    $comp->jobs_count,
                    $comp->applications_count,
                    $comp->total_offers_count,
                    $comp->accepted_offers_count,
                    $comp->max_package ?? 0,
                ]);
            }

            fclose($out);
        }, 'placement-report-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportExcel()
    {
        $data = $this->gatherStats();
        $html = view('dashboards.placement-officer.report-excel', $data)->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="placement-report-' . now()->format('Y-m-d') . '.xls"',
        ]);
    }

    public function printReport()
    {
        return view('dashboards.placement-officer.report-print', $this->gatherStats());
    }
}
