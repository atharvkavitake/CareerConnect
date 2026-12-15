<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Skill;
use Illuminate\Http\Request;

class JobListingController extends Controller
{
    private function checkStudent(): void
    {
        abort_unless(
            auth()->user()->role?->slug === 'student',
            403,
            'Only students can access job listings.'
        );
    }

    public function index(Request $request)
    {
        $this->checkStudent();

        $user = $request->user();
        $profile = $user->studentProfile;

        $query = Job::with(['company', 'category', 'eligibility'])
            ->visibleToStudents()
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('title', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('requirements', 'like', $term)
                        ->orWhereHas('company', fn ($cq) => $cq->where('name', 'like', $term));
                });
            })
            ->when($request->filled('location'), fn ($q) => $q->where('location', 'like', '%' . $request->location . '%'))
            ->when($request->filled('employment_type'), fn ($q) => $q->where('employment_type', $request->employment_type))
            ->when($request->filled('company_id'), fn ($q) => $q->where('company_id', $request->company_id))
            ->when($request->filled('industry'), fn ($q) => $q->whereHas('company', fn ($cq) => $cq->where('industry', $request->industry)))
            ->when($request->filled('category_id'), fn ($q) => $q->where('job_category_id', $request->category_id))
            ->when($request->filled('experience_level'), fn ($q) => $q->where('experience_level', $request->experience_level))
            ->when($request->filled('skill'), fn ($q) => $q->where('requirements', 'like', '%' . $request->skill . '%'))
            ->when($request->filled('min_compensation'), function ($q) use ($request) {
                $min = (float) $request->min_compensation;
                $q->where(function ($sub) use ($min) {
                    $sub->where('salary_max', '>=', $min)
                        ->orWhere('salary_min', '>=', $min)
                        ->orWhere('stipend', '>=', $min);
                });
            });

        match ($request->query('sort')) {
            'salary_desc' => $query->orderByDesc('salary_max'),
            'deadline' => $query->orderBy('application_deadline'),
            default => $query->latest('published_at'),
        };

        if ($request->boolean('eligible_only') && $profile) {
            $matchingIds = (clone $query)->get()
                ->filter(fn ($job) => $job->isEligibleFor($profile)['eligible'])
                ->pluck('id');
            $query->whereIn('id', $matchingIds);
        }

        $jobs = $query->paginate(10)->withQueryString();

        $companies = Company::where('verification_status', 'approved')
            ->where('is_suspended', false)
            ->orderBy('name')
            ->get();

        $categories = JobCategory::where('is_active', true)->orderBy('name')->get();
        $industries = Company::where('verification_status', 'approved')->whereNotNull('industry')->distinct()->orderBy('industry')->pluck('industry');
        $skills = Skill::orderBy('name')->pluck('name');

        $appliedJobIds = $profile
            ? Application::where('student_profile_id', $profile->id)
                ->where('status', '!=', 'withdrawn')
                ->pluck('job_post_id')
                ->toArray()
            : [];

        $savedJobIds = $user->savedJobs()->pluck('job_posts.id')->toArray();

        return view('dashboards.student.jobs', compact(
            'jobs',
            'companies',
            'categories',
            'industries',
            'skills',
            'profile',
            'appliedJobIds',
            'savedJobIds'
        ));
    }

    public function internships(Request $request)
    {
        $this->checkStudent();

        $user = $request->user();
        $profile = $user->studentProfile;

        $query = Job::with(['company', 'category', 'eligibility'])
            ->visibleToStudents()
            ->where('employment_type', 'internship')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('title', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('requirements', 'like', $term)
                        ->orWhereHas('company', fn ($cq) => $cq->where('name', 'like', $term));
                });
            })
            ->when($request->filled('location'), fn ($q) => $q->where('location', 'like', '%' . $request->location . '%'))
            ->when($request->filled('work_mode'), fn ($q) => $q->where('work_mode', $request->work_mode))
            ->when($request->filled('duration'), fn ($q) => $q->where('duration', $request->duration))
            ->when($request->filled('min_stipend'), fn ($q) => $q->where('stipend', '>=', (float) $request->min_stipend))
            ->when($request->filled('skill'), fn ($q) => $q->where('requirements', 'like', '%' . $request->skill . '%'))
            ->latest('published_at');

        if ($request->boolean('eligible_only') && $profile) {
            $matchingIds = (clone $query)->get()
                ->filter(fn ($job) => $job->isEligibleFor($profile)['eligible'])
                ->pluck('id');
            $query->whereIn('id', $matchingIds);
        }

        $internships = $query->paginate(10)->withQueryString();
        $skills = Skill::orderBy('name')->pluck('name');

        $appliedJobIds = $profile
            ? Application::where('student_profile_id', $profile->id)
                ->where('status', '!=', 'withdrawn')
                ->pluck('job_post_id')
                ->toArray()
            : [];

        $savedJobIds = $user->savedJobs()->pluck('job_posts.id')->toArray();

        return view('dashboards.student.internships', compact(
            'internships',
            'skills',
            'profile',
            'appliedJobIds',
            'savedJobIds'
        ));
    }

    public function show(Job $job)
    {
        $this->checkStudent();

        abort_unless(
            $job->status === 'published'
            && $job->moderation_status === 'approved'
            && $job->company?->isVerifiedAndActive(),
            404
        );

        $job->load(['company', 'category', 'eligibility']);
        $user = auth()->user();
        $profile = $user->studentProfile;

        $eligibilityCheck = $job->isEligibleFor($profile);

        $existingApplication = $profile
            ? Application::where('job_post_id', $job->id)
                ->where('student_profile_id', $profile->id)
                ->first()
            : null;

        $isSaved = $user->savedJobs()->where('job_post_id', $job->id)->exists();

        $similarJobs = Job::with('company')
            ->visibleToStudents()
            ->where('id', '!=', $job->id)
            ->where(function ($q) use ($job) {
                $q->where('employment_type', $job->employment_type)
                    ->orWhere('job_category_id', $job->job_category_id);
            })
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('dashboards.student.job-details', compact(
            'job',
            'profile',
            'eligibilityCheck',
            'existingApplication',
            'isSaved',
            'similarJobs'
        ));
    }
}
