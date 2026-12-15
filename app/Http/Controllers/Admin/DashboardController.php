<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\Company;
use App\Models\Job;
use App\Models\Offer;
use App\Models\StudentProfile;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'total_users' => User::count(),
            'total_students' => User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->count(),
            'total_recruiters' => User::whereHas('role', fn ($q) => $q->where('slug', 'recruiter'))->count(),
            'total_officers' => User::whereHas('role', fn ($q) => $q->where('slug', 'placement_officer'))->count(),
            'total_companies' => Company::count(),
            'total_jobs' => Job::where('employment_type', '!=', 'internship')->count(),
            'total_internships' => Job::where('employment_type', 'internship')->count(),
            'total_applications' => Application::where('status', '!=', 'withdrawn')->count(),
            'total_placements' => max(
                Offer::where('status', 'accepted')->count(),
                StudentProfile::where('placement_status', 'placed')->count()
            ),
        ];

        $verificationBreakdown = [
            'approved' => Company::where('verification_status', 'approved')->count(),
            'pending' => Company::where('verification_status', 'pending')->count(),
            'rejected' => Company::where('verification_status', 'rejected')->count(),
            'suspended' => Company::where('is_suspended', true)->count(),
        ];

        $recentLogs = ActivityLog::with('user')->latest()->take(8)->get();
        $pendingCompanies = Company::where('verification_status', 'pending')->latest()->take(5)->get();

        return view('dashboards.admin.index', compact('stats', 'verificationBreakdown', 'recentLogs', 'pendingCompanies'));
    }
}
