<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $company = $request->user()->company;
        if (! $company) {
            return redirect()->route('recruiter.company.edit')
                ->withErrors(['company' => 'Please create your company profile first.']);
        }

        $jobs = Job::where('company_id', $company->id)->orderBy('title')->get();

        $applications = Application::with(['studentProfile.user', 'studentProfile.skills', 'job'])
            ->whereHas('job', fn ($q) => $q->where('company_id', $company->id))
            ->when($request->filled('job_id'), fn ($q) => $q->where('job_post_id', $request->job_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('department'), function ($q) use ($request) {
                $q->whereHas('studentProfile', fn ($sp) => $sp->where('department', 'like', '%' . $request->department . '%'));
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->whereHas('studentProfile', function ($sp) use ($term) {
                    $sp->where('enrollment_number', 'like', $term)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term)->orWhere('email', 'like', $term));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dashboards.recruiter.applications', compact('applications', 'jobs', 'company'));
    }

    public function show(Application $application)
    {
        Gate::authorize('view', $application);

        $application->load([
            'job.company',
            'studentProfile.user',
            'studentProfile.skills',
            'studentProfile.educationRecords',
            'studentProfile.resume',
            'interviews.feedback',
            'offer',
        ]);

        return view('dashboards.recruiter.application-show', compact('application'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        Gate::authorize('updateStatus', $application);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['applied', 'under_review', 'shortlisted', 'rejected', 'interview_scheduled', 'selected', 'offered'])],
            'status_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $application->update([
            'status' => $validated['status'],
            'status_remarks' => $validated['status_remarks'] ?? $application->status_remarks,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $studentUser = $application->studentProfile?->user;
        if ($studentUser) {
            $statusLabel = $application->statusLabel();
            $studentUser->notify(new CareerConnectNotification(
                'Application Status Updated',
                "Your application for {$application->job->title} at {$application->job->company->name} is now '{$statusLabel}'.",
                'application',
                route('student.applications.index')
            ));
        }

        ActivityLogger::log(
            'application.status_updated',
            "Updated application #{$application->id} status to {$validated['status']}.",
            $application
        );

        return back()->with('success', 'Application status updated to ' . $application->statusLabel() . '.');
    }

    public function downloadResume(Application $application)
    {
        Gate::authorize('view', $application);

        $path = $application->resume_snapshot_path ?? $application->studentProfile?->resume?->file_path;
        $name = $application->resume_snapshot_name ?? $application->studentProfile?->resume?->original_name ?? 'resume.pdf';

        abort_unless($path && Storage::disk('local')->exists($path), 404, 'Resume file not found.');

        return Storage::disk('local')->download($path, $name);
    }

    public function previewResume(Application $application)
    {
        Gate::authorize('view', $application);

        $path = $application->resume_snapshot_path ?? $application->studentProfile?->resume?->file_path;
        $name = $application->resume_snapshot_name ?? $application->studentProfile?->resume?->original_name ?? 'resume.pdf';

        abort_unless($path && Storage::disk('local')->exists($path), 404, 'Resume file not found.');

        return Storage::disk('local')->response($path, $name, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
