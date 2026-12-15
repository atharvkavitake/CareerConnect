<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\Company;
use App\Models\Job;
use App\Models\Offer;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportAndLogController extends Controller
{
    public function logs(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->when($request->filled('action'), fn ($q) => $q->where('action', 'like', '%' . $request->action . '%'))
            ->when($request->filled('search'), fn ($q) => $q->where('description', 'like', '%' . $request->search . '%'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('dashboards.admin.logs', compact('logs'));
    }

    public function reports()
    {
        $usersByRole = Role::withCount('users')->get();
        $usersByStatus = User::select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->get();
        $companiesByVerification = Company::select('verification_status', DB::raw('COUNT(*) as total'))->groupBy('verification_status')->get();
        $jobsByType = Job::select('employment_type', DB::raw('COUNT(*) as total'))->groupBy('employment_type')->get();
        $applicationsByStatus = Application::select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->get();
        $offersSummary = Offer::select('status', DB::raw('COUNT(*) as total'), DB::raw('AVG(salary_package) as avg_pkg'))->groupBy('status')->get();
        $placedStudentsCount = StudentProfile::where('placement_status', 'placed')->count();
        $totalStudentsCount = StudentProfile::count();

        return view('dashboards.admin.reports', compact(
            'usersByRole',
            'usersByStatus',
            'companiesByVerification',
            'jobsByType',
            'applicationsByStatus',
            'offersSummary',
            'placedStudentsCount',
            'totalStudentsCount'
        ));
    }

    public function exportCsv(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['CareerConnect System Report', now()->format('Y-m-d H:i:s')]);
            fputcsv($out, []);
            fputcsv($out, ['Role', 'User Count']);
            foreach (Role::withCount('users')->get() as $role) {
                fputcsv($out, [$role->name, $role->users_count]);
            }
            fputcsv($out, []);
            fputcsv($out, ['Application Status', 'Count']);
            foreach (Application::select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->get() as $row) {
                fputcsv($out, [$row->status, $row->total]);
            }
            fclose($out);
        }, 'system-report-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
