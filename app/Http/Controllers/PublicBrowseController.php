<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Offer;
use App\Models\Skill;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PublicBrowseController extends Controller
{
    public function home()
    {
        if (! Schema::hasTable('companies') || ! Schema::hasTable('job_posts')) {
            return view('welcome', [
                'stats' => ['companies' => 0, 'jobs' => 0, 'internships' => 0, 'students' => 0, 'placements' => 0],
                'featuredCompanies' => collect(),
                'latestJobs' => collect(),
                'latestInternships' => collect(),
                'categories' => collect(),
            ]);
        }
        $stats = [
            'companies' => Company::where('verification_status', 'approved')->where('is_suspended', false)->count(),
            'jobs' => Job::visibleToStudents()->where('employment_type', '!=', 'internship')->count(),
            'internships' => Job::visibleToStudents()->where('employment_type', 'internship')->count(),
            'students' => StudentProfile::count(),
            'placements' => max(
                Offer::where('status', 'accepted')->count(),
                StudentProfile::where('placement_status', 'placed')->count()
            ),
        ];

        $featuredCompanies = Company::withCount([
            'jobs as open_jobs_count' => fn ($q) => $q->where('status', 'published')->where('moderation_status', 'approved'),
        ])
            ->where('verification_status', 'approved')
            ->where('is_suspended', false)
            ->orderByDesc('open_jobs_count')
            ->take(8)
            ->get();

        $latestJobs = Job::with(['company', 'category'])
            ->visibleToStudents()
            ->where('employment_type', '!=', 'internship')
            ->latest('published_at')
            ->take(6)
            ->get();

        $latestInternships = Job::with(['company', 'category'])
            ->visibleToStudents()
            ->where('employment_type', 'internship')
            ->latest('published_at')
            ->take(6)
            ->get();

        $categories = JobCategory::withCount([
            'jobs as active_jobs_count' => fn ($q) => $q->visibleToStudents(),
        ])
            ->where('is_active', true)
            ->orderByDesc('active_jobs_count')
            ->take(6)
            ->get();

        return view('welcome', compact(
            'stats',
            'featuredCompanies',
            'latestJobs',
            'latestInternships',
            'categories'
        ));
    }

    public function jobs(Request $request)
    {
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
            ->when($request->filled('company'), fn ($q) => $q->whereHas('company', fn ($cq) => $cq->where('name', 'like', '%' . $request->company . '%')))
            ->when($request->filled('location'), fn ($q) => $q->where('location', 'like', '%' . $request->location . '%'))
            ->when($request->filled('industry'), fn ($q) => $q->whereHas('company', fn ($cq) => $cq->where('industry', $request->industry)))
            ->when($request->filled('employment_type'), fn ($q) => $q->where('employment_type', $request->employment_type))
            ->when($request->filled('experience_level'), fn ($q) => $q->where('experience_level', $request->experience_level))
            ->when($request->filled('skill'), fn ($q) => $q->where('requirements', 'like', '%' . $request->skill . '%'))
            ->when($request->filled('category'), fn ($q) => $q->where('job_category_id', $request->category))
            ->when($request->filled('min_salary'), function ($q) use ($request) {
                $min = (float) $request->min_salary;
                $q->where(fn ($sub) => $sub->where('salary_max', '>=', $min)->orWhere('stipend', '>=', $min));
            });

        match ($request->query('sort')) {
            'salary_desc' => $query->orderByDesc('salary_max'),
            'deadline' => $query->orderBy('application_deadline'),
            default => $query->latest('published_at'),
        };

        $jobs = $query->paginate(12)->withQueryString();
        $industries = Company::where('verification_status', 'approved')->whereNotNull('industry')->distinct()->orderBy('industry')->pluck('industry');
        $skills = Skill::orderBy('name')->pluck('name');

        return view('public.jobs', compact('jobs', 'industries', 'skills'));
    }

    public function internships(Request $request)
    {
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

        $internships = $query->paginate(12)->withQueryString();
        $skills = Skill::orderBy('name')->pluck('name');

        return view('public.internships', compact('internships', 'skills'));
    }

    public function showJob(Job $job)
    {
        abort_unless(
            $job->status === 'published'
            && $job->moderation_status === 'approved'
            && $job->company?->isVerifiedAndActive(),
            404
        );

        $job->load(['company', 'category', 'eligibility']);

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

        return view('public.job-details', compact('job', 'similarJobs'));
    }

    public function companies(Request $request)
    {
        $companies = Company::withCount([
            'jobs as open_jobs_count' => fn ($q) => $q->where('status', 'published')->where('moderation_status', 'approved'),
        ])
            ->where('verification_status', 'approved')
            ->where('is_suspended', false)
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->when($request->filled('city'), fn ($q) => $q->where('city', 'like', '%' . $request->city . '%'))
            ->when($request->filled('industry'), fn ($q) => $q->where('industry', $request->industry))
            ->orderByDesc('open_jobs_count')
            ->paginate(12)
            ->withQueryString();

        $industries = Company::where('verification_status', 'approved')->whereNotNull('industry')->distinct()->orderBy('industry')->pluck('industry');
        $cities = ['Kolhapur', 'Pune', 'Bengaluru', 'Mumbai'];

        return view('public.companies', compact('companies', 'industries', 'cities'));
    }
}
