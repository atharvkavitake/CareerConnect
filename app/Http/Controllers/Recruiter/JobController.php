<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\EligibilityCriteria;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JobController extends Controller
{
    private function checkRecruiter(): void
    {
        abort_unless(auth()->user()->role?->slug === 'recruiter', 403);
    }

    private function checkJobOwnership(Job $job): void
    {
        $this->checkRecruiter();

        abort_unless(
            auth()->user()->company_id === $job->company_id,
            403,
            'You are not allowed to manage this job.'
        );
    }

    public function index(Request $request)
    {
        $this->checkRecruiter();

        $company = auth()->user()->company;
        if (! $company) {
            return redirect()->route('recruiter.company.edit')
                ->withErrors(['company' => 'Please complete your company profile first.']);
        }

        $jobs = Job::with(['category', 'eligibility'])
            ->withCount('applications')
            ->where('company_id', $company->id)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('employment_type'), fn ($q) => $q->where('employment_type', $request->employment_type))
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', '%' . $request->search . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboards.recruiter.jobs', compact('jobs', 'company'));
    }

    public function internships(Request $request)
    {
        $this->checkRecruiter();

        $company = auth()->user()->company;
        if (! $company) {
            return redirect()->route('recruiter.company.edit')
                ->withErrors(['company' => 'Please complete your company profile first.']);
        }

        $jobs = Job::with(['category', 'eligibility'])
            ->withCount('applications')
            ->where('company_id', $company->id)
            ->where('employment_type', 'internship')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboards.recruiter.internships', compact('jobs', 'company'));
    }

    public function create(Request $request)
    {
        $this->checkRecruiter();

        $company = auth()->user()->company;
        if (! $company) {
            return redirect()->route('recruiter.company.edit')
                ->withErrors(['company' => 'Please create your company profile first.']);
        }

        abort_unless(
            $company->isVerifiedAndActive(),
            403,
            'Your company must be approved and active before posting jobs.'
        );

        $categories = JobCategory::where('is_active', true)->orderBy('name')->get();
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $defaultType = $request->query('type') === 'internship' ? 'internship' : 'full_time';

        return view('dashboards.recruiter.create-job', compact('categories', 'departments', 'defaultType'));
    }

    public function store(Request $request)
    {
        $this->checkRecruiter();

        $user = auth()->user();
        $company = $user->company;

        abort_unless($company && $company->isVerifiedAndActive(), 403, 'Your company must be approved before posting jobs.');

        $validated = $this->validateJob($request);
        $status = $request->input('action') === 'draft' ? 'draft' : 'published';
        $requireModeration = (bool) Setting::getValue('require_job_moderation', false);

        $job = DB::transaction(function () use ($validated, $company, $user, $status, $requireModeration) {
            $jobData = collect($validated)->except([
                'min_cgpa', 'max_backlogs', 'eligible_departments', 'eligible_graduation_years', 'eligibility_notes',
            ])->toArray();

            $jobData['company_id'] = $company->id;
            $jobData['posted_by'] = $user->id;
            $jobData['status'] = $status;
            $jobData['published_at'] = $status === 'published' ? now() : null;
            $jobData['moderation_status'] = ($status === 'published' && $requireModeration) ? 'pending' : 'approved';

            $job = Job::create($jobData);

            $this->syncEligibility($job, $validated);

            return $job;
        });

        if ($job->status === 'published' && $job->moderation_status === 'approved') {
            $this->notifyStudentsAboutNewJob($job);
        }

        ActivityLogger::log('job.created', "{$user->name} created job '{$job->title}' ({$job->status}).", $job);

        $redirectRoute = $job->employment_type === 'internship' ? 'recruiter.internships.index' : 'recruiter.jobs.index';

        return redirect()
            ->route($redirectRoute)
            ->with('success', $status === 'draft' ? 'Opportunity saved as draft.' : 'Opportunity published successfully!');
    }

    public function edit(Job $job)
    {
        $this->checkJobOwnership($job);
        $job->load('eligibility');

        $categories = JobCategory::where('is_active', true)->orderBy('name')->get();
        $departments = Department::where('is_active', true)->orderBy('name')->get();

        return view('dashboards.recruiter.edit-job', compact('job', 'categories', 'departments'));
    }

    public function update(Request $request, Job $job)
    {
        $this->checkJobOwnership($job);

        $validated = $this->validateJob($request);

        DB::transaction(function () use ($request, $job, $validated) {
            $jobData = collect($validated)->except([
                'min_cgpa', 'max_backlogs', 'eligible_departments', 'eligible_graduation_years', 'eligibility_notes',
            ])->toArray();

            if ($request->filled('status') && in_array($request->status, ['draft', 'published', 'closed'], true)) {
                $jobData['status'] = $request->status;
                if ($request->status === 'published' && ! $job->published_at) {
                    $jobData['published_at'] = now();
                }
            }

            $job->update($jobData);
            $this->syncEligibility($job, $validated);
        });

        ActivityLogger::log('job.updated', "Updated job '{$job->title}'.", $job);

        return redirect()
            ->route('recruiter.jobs.index')
            ->with('success', 'Job updated successfully!');
    }

    public function updateStatus(Request $request, Job $job)
    {
        $this->checkJobOwnership($job);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['draft', 'published', 'closed'])],
        ]);

        $wasPublished = $job->status === 'published';

        $job->update([
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? ($job->published_at ?? now()) : $job->published_at,
        ]);

        if (! $wasPublished && $validated['status'] === 'published' && $job->moderation_status === 'approved') {
            $this->notifyStudentsAboutNewJob($job);
        }

        ActivityLogger::log('job.status_changed', "Changed job '{$job->title}' status to {$validated['status']}.", $job);

        return back()->with('success', 'Job status updated to ' . ucfirst($validated['status']) . '.');
    }

    public function destroy(Job $job)
    {
        $this->checkJobOwnership($job);

        $title = $job->title;
        $job->delete();

        ActivityLogger::log('job.deleted', "Deleted job '{$title}'.");

        return redirect()
            ->route('recruiter.jobs.index')
            ->with('success', 'Job deleted successfully!');
    }

    private function validateJob(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'job_category_id' => ['nullable', 'exists:job_categories,id'],
            'employment_type' => ['required', Rule::in(['full_time', 'part_time', 'internship', 'contract'])],
            'work_mode' => ['nullable', Rule::in(['onsite', 'remote', 'hybrid'])],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'requirements' => ['nullable', 'string', 'max:10000'],
            'responsibilities' => ['nullable', 'string', 'max:10000'],
            'experience_level' => ['nullable', 'string', 'max:100'],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'gte:salary_min'],
            'stipend' => ['nullable', 'numeric', 'min:0'],
            'duration' => ['nullable', 'string', 'max:100'],
            'openings' => ['required', 'integer', 'min:1', 'max:1000'],
            'application_deadline' => ['nullable', 'date'],
            'min_cgpa' => ['nullable', 'numeric', 'between:0,10'],
            'max_backlogs' => ['nullable', 'integer', 'min:0', 'max:50'],
            'eligible_departments' => ['nullable', 'array'],
            'eligible_departments.*' => ['string', 'max:255'],
            'eligible_graduation_years' => ['nullable', 'string', 'max:255'],
            'eligibility_notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    private function syncEligibility(Job $job, array $validated): void
    {
        $years = null;
        if (! empty($validated['eligible_graduation_years'])) {
            $years = array_values(array_filter(array_map(
                fn ($v) => (int) trim($v),
                explode(',', $validated['eligible_graduation_years'])
            )));
        }

        EligibilityCriteria::updateOrCreate(
            ['job_post_id' => $job->id],
            [
                'min_cgpa' => $validated['min_cgpa'] ?? null,
                'max_backlogs' => $validated['max_backlogs'] ?? null,
                'eligible_departments' => ! empty($validated['eligible_departments']) ? array_values($validated['eligible_departments']) : null,
                'eligible_graduation_years' => $years ?: null,
                'additional_notes' => $validated['eligibility_notes'] ?? null,
            ]
        );
    }

    private function notifyStudentsAboutNewJob(Job $job): void
    {
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))
            ->where('status', 'active')
            ->get();

        foreach ($students as $student) {
            $student->notify(new CareerConnectNotification(
                'New Opportunity Published',
                "{$job->company->name} posted '{$job->title}'.",
                'job',
                route('student.jobs.show', $job)
            ));
        }
    }
}
