<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use App\Models\StudentProfile;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    public function index(Request $request)
    {
        $profile = StudentProfile::firstOrCreate(['user_id' => $request->user()->id]);

        $interviews = Interview::with(['application.job.company', 'feedback'])
            ->whereHas('application', fn ($q) => $q->where('student_profile_id', $profile->id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('scheduled_at')
            ->paginate(10)
            ->withQueryString();

        return view('dashboards.student.interviews', compact('interviews'));
    }
}
