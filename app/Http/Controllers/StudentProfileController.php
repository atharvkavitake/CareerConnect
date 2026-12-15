<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentProfileController extends Controller
{
    public function edit()
    {
        abort_unless(auth()->user()->role?->slug === 'student', 403);

        $user = auth()->user();
        $profile = $user->studentProfile;
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $courses = Course::where('is_active', true)->orderBy('name')->get();

        return view('dashboards.student.profile', compact('profile', 'departments', 'courses', 'user'));
    }

    public function update(Request $request)
    {
        abort_unless(auth()->user()->role?->slug === 'student', 403);

        $user = auth()->user();
        $existingProfile = $user->studentProfile;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:10'],

            'department_id' => ['nullable', 'exists:departments,id'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'department' => ['nullable', 'string', 'max:255'],
            'course' => ['nullable', 'string', 'max:255'],
            'enrollment_number' => ['nullable', 'string', 'max:100'],
            'graduation_year' => ['nullable', 'integer', 'between:2020,2100'],
            'cgpa' => ['nullable', 'numeric', 'between:0,10'],
            'active_backlogs' => ['nullable', 'integer', 'min:0', 'max:50'],

            'bio' => ['nullable', 'string', 'max:2000'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user->update(['name' => $validated['name']]);
        unset($validated['name']);

        if (! empty($validated['department_id'])) {
            $dept = Department::find($validated['department_id']);
            if ($dept && empty($validated['department'])) {
                $validated['department'] = $dept->name;
            }
        }

        if (! empty($validated['course_id'])) {
            $course = Course::find($validated['course_id']);
            if ($course && empty($validated['course'])) {
                $validated['course'] = $course->name;
            }
        }

        if ($request->hasFile('profile_picture')) {
            $newPath = $request->file('profile_picture')->store('profile-pictures', 'local');
            if ($existingProfile?->profile_picture) {
                Storage::disk('local')->delete($existingProfile->profile_picture);
            }
            $validated['profile_picture'] = $newPath;
        } else {
            unset($validated['profile_picture']);
        }

        $validated['active_backlogs'] = $validated['active_backlogs'] ?? ($existingProfile?->active_backlogs ?? 0);

        StudentProfile::updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return redirect()
            ->route('student.profile.edit')
            ->with('success', 'Your profile has been saved successfully!');
    }

    public function avatar(StudentProfile $studentProfile)
    {
        $viewer = auth()->user();
        abort_unless(
            $viewer->id === $studentProfile->user_id
            || $viewer->hasRole(['recruiter', 'placement_officer', 'super_admin']),
            403
        );

        abort_unless(
            $studentProfile->profile_picture && Storage::disk('local')->exists($studentProfile->profile_picture),
            404
        );

        return Storage::disk('local')->response($studentProfile->profile_picture);
    }
}
