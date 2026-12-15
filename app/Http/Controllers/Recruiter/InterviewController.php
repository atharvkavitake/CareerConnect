<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Interview;
use App\Models\InterviewFeedback;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class InterviewController extends Controller
{
    public function index(Request $request)
    {
        $company = $request->user()->company;
        if (! $company) {
            return redirect()->route('recruiter.company.edit');
        }

        $interviews = Interview::with(['application.studentProfile.user', 'application.job', 'feedback'])
            ->whereHas('application.job', fn ($q) => $q->where('company_id', $company->id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('scheduled_at')
            ->paginate(12)
            ->withQueryString();

        return view('dashboards.recruiter.interviews', compact('interviews', 'company'));
    }

    public function store(Request $request, Application $application)
    {
        Gate::authorize('updateStatus', $application);

        $validated = $request->validate([
            'round_name' => ['required', 'string', 'max:150'],
            'interview_type' => ['required', Rule::in(['online', 'in_person', 'phone', 'technical', 'hr'])],
            'scheduled_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:480'],
            'meeting_link' => ['nullable', 'url', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'instructions' => ['nullable', 'string', 'max:2000'],
        ]);

        $interview = DB::transaction(function () use ($validated, $application, $request) {
            $interview = Interview::create([
                'application_id' => $application->id,
                'scheduled_by' => $request->user()->id,
                'round_name' => $validated['round_name'],
                'interview_type' => $validated['interview_type'],
                'scheduled_at' => $validated['scheduled_at'],
                'duration_minutes' => $validated['duration_minutes'],
                'meeting_link' => $validated['meeting_link'] ?? null,
                'location' => $validated['location'] ?? null,
                'instructions' => $validated['instructions'] ?? null,
                'status' => 'scheduled',
                'result' => 'pending',
            ]);

            $application->update([
                'status' => 'interview_scheduled',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            return $interview;
        });

        $studentUser = $application->studentProfile?->user;
        if ($studentUser) {
            $studentUser->notify(new CareerConnectNotification(
                'Interview Scheduled',
                "{$interview->round_name} for {$application->job->title} at {$application->job->company->name} on {$interview->scheduled_at->format('d M Y, h:i A')}.",
                'interview',
                route('student.interviews.index')
            ));
        }

        ActivityLogger::log('interview.scheduled', "Scheduled interview #{$interview->id} for application #{$application->id}.", $interview);

        return back()->with('success', 'Interview scheduled and candidate notified.');
    }

    public function update(Request $request, Interview $interview)
    {
        Gate::authorize('manage', $interview);

        $validated = $request->validate([
            'round_name' => ['required', 'string', 'max:150'],
            'interview_type' => ['required', Rule::in(['online', 'in_person', 'phone', 'technical', 'hr'])],
            'scheduled_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:480'],
            'meeting_link' => ['nullable', 'url', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'instructions' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['scheduled', 'rescheduled', 'completed', 'cancelled'])],
            'result' => ['required', Rule::in(['pending', 'passed', 'failed', 'on_hold'])],
        ]);

        $interview->update($validated);

        $studentUser = $interview->application?->studentProfile?->user;
        if ($studentUser) {
            $studentUser->notify(new CareerConnectNotification(
                'Interview Updated',
                "Your {$interview->round_name} for {$interview->application->job->title} has been updated ({$interview->status}).",
                'interview',
                route('student.interviews.index')
            ));
        }

        ActivityLogger::log('interview.updated', "Updated interview #{$interview->id} ({$validated['status']} / {$validated['result']}).", $interview);

        return back()->with('success', 'Interview details updated.');
    }

    public function storeFeedback(Request $request, Interview $interview)
    {
        Gate::authorize('manage', $interview);

        $validated = $request->validate([
            'technical_rating' => ['nullable', 'integer', 'between:1,5'],
            'communication_rating' => ['nullable', 'integer', 'between:1,5'],
            'overall_rating' => ['nullable', 'integer', 'between:1,5'],
            'recommendation' => ['nullable', Rule::in(['strongly_recommend', 'recommend', 'neutral', 'do_not_recommend'])],
            'comments' => ['required', 'string', 'max:2000'],
            'result' => ['nullable', Rule::in(['pending', 'passed', 'failed', 'on_hold'])],
        ]);

        DB::transaction(function () use ($interview, $validated, $request) {
            InterviewFeedback::updateOrCreate(
                ['interview_id' => $interview->id],
                [
                    'evaluator_id' => $request->user()->id,
                    'technical_rating' => $validated['technical_rating'] ?? null,
                    'communication_rating' => $validated['communication_rating'] ?? null,
                    'overall_rating' => $validated['overall_rating'] ?? null,
                    'recommendation' => $validated['recommendation'] ?? null,
                    'comments' => $validated['comments'],
                ]
            );

            $interview->update([
                'status' => 'completed',
                'result' => $validated['result'] ?? $interview->result,
            ]);
        });

        ActivityLogger::log('interview.feedback_recorded', "Recorded feedback for interview #{$interview->id}.", $interview);

        return back()->with('success', 'Interview feedback saved successfully.');
    }
}
