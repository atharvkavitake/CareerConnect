<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Application;
use App\Models\Interview;
use App\Models\Job;
use App\Models\Offer;
use App\Models\PlacementDrive;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $profile = $user->studentProfile;

        $applicationsQuery = $profile ? $profile->applications() : Application::whereRaw('1 = 0');
        $applicationsCount = (clone $applicationsQuery)->where('status', '!=', 'withdrawn')->count();
        $shortlistedCount = (clone $applicationsQuery)->whereIn('status', ['shortlisted', 'interview_scheduled', 'selected', 'offered'])->count();

        $recentApplications = $profile
            ? $profile->applications()->with(['job.company'])->latest()->take(5)->get()
            : collect();

        $statusBreakdown = $profile
            ? $profile->applications()
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray()
            : [];

        $upcomingInterviews = $profile
            ? Interview::with(['application.job.company'])
                ->whereHas('application', fn ($q) => $q->where('student_profile_id', $profile->id))
                ->whereIn('status', ['scheduled', 'rescheduled'])
                ->where('scheduled_at', '>=', now()->subHours(2))
                ->orderBy('scheduled_at')
                ->take(5)
                ->get()
            : collect();

        $pendingOffers = $profile
            ? Offer::with(['company', 'application.job'])
                ->where('student_profile_id', $profile->id)
                ->where('status', 'pending')
                ->latest()
                ->get()
            : collect();

        $receivedOffersCount = $profile
            ? Offer::where('student_profile_id', $profile->id)->where('status', '!=', 'withdrawn')->count()
            : 0;

        $availableJobsCount = Job::visibleToStudents()->where('employment_type', '!=', 'internship')->count();
        $availableInternshipsCount = Job::visibleToStudents()->where('employment_type', 'internship')->count();
        $savedJobsCount = $user->savedJobs()->count();

        $recentNotifications = $user->notifications()->latest()->take(5)->get();

        $announcements = Announcement::whereIn('audience', ['all', 'students', 'eligible_students'])
            ->whereNotNull('published_at')
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        $recentJobs = Job::with(['company', 'eligibility'])
            ->visibleToStudents()
            ->where('employment_type', '!=', 'internship')
            ->latest('published_at')
            ->take(4)
            ->get();

        $recentInternships = Job::with(['company', 'eligibility'])
            ->visibleToStudents()
            ->where('employment_type', 'internship')
            ->latest('published_at')
            ->take(4)
            ->get();

        $upcomingDrives = PlacementDrive::with('companies')
            ->whereIn('status', ['upcoming', 'ongoing'])
            ->orderBy('drive_date')
            ->take(4)
            ->get();

        $completion = $profile ? $profile->completionPercentage() : 0;

        return view('dashboards.student.index', compact(
            'profile',
            'completion',
            'applicationsCount',
            'shortlistedCount',
            'recentApplications',
            'statusBreakdown',
            'upcomingInterviews',
            'pendingOffers',
            'receivedOffersCount',
            'availableJobsCount',
            'availableInternshipsCount',
            'savedJobsCount',
            'recentNotifications',
            'announcements',
            'recentJobs',
            'recentInternships',
            'upcomingDrives'
        ));
    }
}
