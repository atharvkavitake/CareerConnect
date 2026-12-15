<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Models\StudentProfile;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $profile = StudentProfile::firstOrCreate(['user_id' => $request->user()->id]);

        $applications = Application::with(['job.company', 'interviews', 'offer'])
            ->where('student_profile_id', $profile->id)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->whereHas('job', function ($jq) use ($term) {
                    $jq->where('title', 'like', $term)
                        ->orWhereHas('company', fn ($cq) => $cq->where('name', 'like', $term));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboards.student.applications', compact('applications'));
    }

    public function store(Request $request, Job $job)
    {
        $user = $request->user();
        $profile = $user->studentProfile;

        if (! $profile) {
            return redirect()->route('student.profile.edit')
                ->withErrors(['profile' => 'Please complete your student profile before applying.']);
        }

        if ($job->status !== 'published' || $job->moderation_status !== 'approved' || ! $job->company?->isVerifiedAndActive()) {
            abort(404);
        }

        if ($job->isExpired()) {
            return back()->withErrors(['application' => 'The application deadline for this position has passed.']);
        }

        if (! $profile->resume) {
            return redirect()->route('student.resume.edit')
                ->withErrors(['resume' => 'Please upload your PDF resume before applying for jobs.']);
        }

        $eligibility = $job->isEligibleFor($profile);
        if (! $eligibility['eligible']) {
            return back()->withErrors(['eligibility' => implode(' ', $eligibility['reasons'])]);
        }

        $validated = $request->validate([
            'cover_letter' => ['nullable', 'string', 'max:3000'],
        ]);

        $existing = Application::where('job_post_id', $job->id)
            ->where('student_profile_id', $profile->id)
            ->first();

        if ($existing && $existing->status !== 'withdrawn') {
            return back()->withErrors(['application' => 'You have already applied for this position.']);
        }

        $application = DB::transaction(function () use ($existing, $job, $profile, $validated) {
            $resume = $profile->resume;

            if ($existing && $existing->status === 'withdrawn') {
                $existing->update([
                    'resume_id' => $resume?->id,
                    'resume_snapshot_path' => $resume?->file_path,
                    'resume_snapshot_name' => $resume?->original_name,
                    'cover_letter' => $validated['cover_letter'] ?? null,
                    'status' => 'applied',
                    'status_remarks' => null,
                ]);
                return $existing;
            }

            return Application::create([
                'job_post_id' => $job->id,
                'student_profile_id' => $profile->id,
                'resume_id' => $resume?->id,
                'resume_snapshot_path' => $resume?->file_path,
                'resume_snapshot_name' => $resume?->original_name,
                'cover_letter' => $validated['cover_letter'] ?? null,
                'status' => 'applied',
            ]);
        });

        if ($job->recruiter) {
            $job->recruiter->notify(new CareerConnectNotification(
                'New Job Application Received',
                "{$user->name} applied for {$job->title}.",
                'application',
                route('recruiter.applications.show', $application)
            ));
        }

        $user->notify(new CareerConnectNotification(
            'Application Submitted',
            "Your application for {$job->title} at {$job->company->name} has been submitted.",
            'application',
            route('student.applications.index')
        ));

        ActivityLogger::log(
            'application.submitted',
            "{$user->name} applied for {$job->title} at {$job->company->name}.",
            $application
        );

        return redirect()->route('student.applications.index')
            ->with('success', "Successfully applied for {$job->title}!");
    }

    public function withdraw(Request $request, Application $application)
    {
        Gate::authorize('withdraw', $application);

        $application->update([
            'status' => 'withdrawn',
            'status_remarks' => 'Withdrawn by student on ' . now()->format('d M Y'),
        ]);

        if ($application->job?->recruiter) {
            $application->job->recruiter->notify(new CareerConnectNotification(
                'Application Withdrawn',
                "{$request->user()->name} withdrew their application for {$application->job->title}.",
                'application',
                route('recruiter.applications.index')
            ));
        }

        ActivityLogger::log(
            'application.withdrawn',
            "{$request->user()->name} withdrew application #{$application->id}.",
            $application
        );

        return back()->with('success', 'Your application has been withdrawn.');
    }
}
