<?php

namespace App\Http\Controllers\PlacementOfficer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Department;
use App\Models\StudentProfile;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = StudentProfile::with(['user', 'resume'])
            ->whereHas('user', fn ($q) => $q->whereHas('role', fn ($rq) => $rq->where('slug', 'student')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('enrollment_number', 'like', $term)
                        ->orWhere('department', 'like', $term)
                        ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', $term)->orWhere('email', 'like', $term));
                });
            })
            ->when($request->filled('department'), fn ($q) => $q->where('department', 'like', '%' . $request->department . '%'))
            ->when($request->filled('course'), fn ($q) => $q->where('course', 'like', '%' . $request->course . '%'))
            ->when($request->filled('graduation_year'), fn ($q) => $q->where('graduation_year', $request->graduation_year))
            ->when($request->filled('placement_status'), fn ($q) => $q->where('placement_status', $request->placement_status))
            ->when($request->filled('eligible'), fn ($q) => $q->where('is_placement_eligible', $request->eligible === '1'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();

        return view('dashboards.placement-officer.students', compact('students', 'departments', 'courses'));
    }

    public function show(StudentProfile $studentProfile)
    {
        $studentProfile->load([
            'user',
            'skills',
            'educationRecords',
            'resume',
            'applications.job.company',
            'offers.company',
        ]);

        return view('dashboards.placement-officer.student-show', ['student' => $studentProfile]);
    }

    public function updateEligibility(Request $request, StudentProfile $studentProfile)
    {
        $validated = $request->validate([
            'is_placement_eligible' => ['required', 'boolean'],
            'placement_status' => ['required', Rule::in(['unplaced', 'placed', 'opted_out'])],
            'active_backlogs' => ['required', 'integer', 'min:0', 'max:50'],
            'eligibility_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $studentProfile->update($validated);

        if ($studentProfile->user) {
            $statusWord = $validated['is_placement_eligible'] ? 'Eligible' : 'Restricted';
            $studentProfile->user->notify(new CareerConnectNotification(
                'Placement Eligibility Updated',
                "Your campus placement eligibility was updated to '{$statusWord}' (Status: " . ucfirst($validated['placement_status']) . ').',
                'eligibility',
                route('student.profile.edit')
            ));
        }

        ActivityLogger::log(
            'student.eligibility_updated',
            "Updated eligibility for student #{$studentProfile->id} ({$studentProfile->user?->name}).",
            $studentProfile
        );

        return back()->with('success', 'Student eligibility & placement status updated.');
    }

    public function downloadResume(StudentProfile $studentProfile)
    {
        $resume = $studentProfile->resume;
        abort_unless($resume && Storage::disk('local')->exists($resume->file_path), 404, 'Resume not found.');

        return Storage::disk('local')->download($resume->file_path, $resume->original_name);
    }
}
