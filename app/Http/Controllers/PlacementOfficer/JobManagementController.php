<?php

namespace App\Http\Controllers\PlacementOfficer;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class JobManagementController extends Controller
{
    public function index(Request $request)
    {
        $jobs = Job::with(['company', 'recruiter'])
            ->withCount('applications')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->where('title', 'like', $term)
                    ->orWhereHas('company', fn ($cq) => $cq->where('name', 'like', $term));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('moderation_status'), fn ($q) => $q->where('moderation_status', $request->moderation_status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dashboards.placement-officer.jobs', compact('jobs'));
    }

    public function moderate(Request $request, Job $job)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject,close'],
            'moderation_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['action'] === 'close') {
            $job->update(['status' => 'closed']);
            $message = "Job '{$job->title}' closed.";
        } else {
            $modStatus = $validated['action'] === 'approve' ? 'approved' : 'rejected';
            $job->update([
                'moderation_status' => $modStatus,
                'moderation_remarks' => $validated['moderation_remarks'] ?? null,
                'moderated_by' => $request->user()->id,
                'moderated_at' => now(),
                'status' => $modStatus === 'rejected' ? 'closed' : $job->status,
            ]);
            $message = "Job '{$job->title}' marked as {$modStatus}.";
        }

        if ($job->recruiter) {
            $job->recruiter->notify(new CareerConnectNotification(
                'Job Moderation Update',
                $message,
                'job',
                route('recruiter.jobs.index')
            ));
        }

        ActivityLogger::log('job.moderated', $message, $job);

        return back()->with('success', $message);
    }

    public function closeExpired()
    {
        $count = Job::where('status', 'published')
            ->whereNotNull('application_deadline')
            ->whereDate('application_deadline', '<', now()->toDateString())
            ->update(['status' => 'closed']);

        ActivityLogger::log('job.close_expired', "Closed {$count} expired job listing(s).");

        return back()->with('success', "Closed {$count} expired job listing(s).");
    }
}
