<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class SavedJobController extends Controller
{
    public function index(Request $request)
    {
        $savedJobs = $request->user()
            ->savedJobs()
            ->with(['company', 'eligibility'])
            ->visibleToStudents()
            ->latest('saved_jobs.created_at')
            ->paginate(10);

        return view('dashboards.student.saved-jobs', compact('savedJobs'));
    }

    public function toggle(Request $request, Job $job)
    {
        $user = $request->user();
        $exists = $user->savedJobs()->where('job_post_id', $job->id)->exists();

        if ($exists) {
            $user->savedJobs()->detach($job->id);
            $message = 'Job removed from saved list.';
        } else {
            $user->savedJobs()->attach($job->id);
            $message = 'Job saved to your bookmarks.';
        }

        return back()->with('success', $message);
    }
}
