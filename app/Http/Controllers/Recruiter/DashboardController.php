<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Interview;
use App\Models\Job;
use App\Models\Offer;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $company = $user->company;

        $stats = [
            'total_jobs' => 0,
            'total_internships' => 0,
            'active_jobs' => 0,
            'total_applicants' => 0,
            'shortlisted' => 0,
            'interviews_scheduled' => 0,
            'selected' => 0,
            'offers_accepted' => 0,
        ];

        $recentApplications = collect();
        $upcomingInterviews = collect();
        $jobPerformance = collect();

        if ($company) {
            $stats['total_jobs'] = Job::where('company_id', $company->id)
                ->where('employment_type', '!=', 'internship')
                ->count();
            $stats['total_internships'] = Job::where('company_id', $company->id)
                ->where('employment_type', 'internship')
                ->count();
            $stats['active_jobs'] = Job::where('company_id', $company->id)->where('status', 'published')->count();

            $jobPerformance = Job::withCount('applications')
                ->where('company_id', $company->id)
                ->latest()
                ->take(5)
                ->get();

            $appBase = Application::whereHas('job', fn ($q) => $q->where('company_id', $company->id))
                ->where('status', '!=', 'withdrawn');

            $stats['total_applicants'] = (clone $appBase)->count();
            $stats['shortlisted'] = (clone $appBase)->whereIn('status', ['shortlisted', 'interview_scheduled'])->count();
            $stats['selected'] = (clone $appBase)->whereIn('status', ['selected', 'offered'])->count();

            $stats['interviews_scheduled'] = Interview::whereHas('application.job', fn ($q) => $q->where('company_id', $company->id))
                ->whereIn('status', ['scheduled', 'rescheduled'])
                ->count();

            $stats['offers_accepted'] = Offer::where('company_id', $company->id)
                ->where('status', 'accepted')
                ->count();

            $recentApplications = Application::with(['studentProfile.user', 'job'])
                ->whereHas('job', fn ($q) => $q->where('company_id', $company->id))
                ->latest()
                ->take(6)
                ->get();

            $upcomingInterviews = Interview::with(['application.studentProfile.user', 'application.job'])
                ->whereHas('application.job', fn ($q) => $q->where('company_id', $company->id))
                ->whereIn('status', ['scheduled', 'rescheduled'])
                ->where('scheduled_at', '>=', now()->subHours(2))
                ->orderBy('scheduled_at')
                ->take(5)
                ->get();
        }

        return view('dashboards.recruiter.index', compact(
            'company',
            'stats',
            'recentApplications',
            'upcomingInterviews',
            'jobPerformance'
        ));
    }
}
