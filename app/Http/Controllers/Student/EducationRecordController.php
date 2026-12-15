<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\EducationRecord;
use App\Models\StudentProfile;
use Illuminate\Http\Request;

class EducationRecordController extends Controller
{
    private function getProfile(): StudentProfile
    {
        return StudentProfile::firstOrCreate(['user_id' => auth()->id()]);
    }

    public function index()
    {
        $profile = $this->getProfile();
        $records = $profile->educationRecords()->get();

        return view('dashboards.student.education', compact('profile', 'records'));
    }

    public function store(Request $request)
    {
        $profile = $this->getProfile();

        $validated = $request->validate([
            'institution_name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:150'],
            'department' => ['nullable', 'string', 'max:150'],
            'passing_year' => ['required', 'integer', 'between:2005,2040'],
            'score_type' => ['required', 'in:CGPA,Percentage'],
            'score_value' => ['required', 'numeric', 'min:0', 'max:100'],
            'is_current' => ['nullable', 'boolean'],
        ]);

        if ($validated['score_type'] === 'CGPA' && (float) $validated['score_value'] > 10) {
            return back()->withInput()->withErrors(['score_value' => 'CGPA cannot exceed 10.00.']);
        }

        $validated['is_current'] = $request->boolean('is_current');
        $profile->educationRecords()->create($validated);

        return redirect()->route('student.education.index')->with('success', 'Academic record added successfully.');
    }

    public function update(Request $request, EducationRecord $educationRecord)
    {
        $profile = $this->getProfile();
        abort_unless($educationRecord->student_profile_id === $profile->id, 403);

        $validated = $request->validate([
            'institution_name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:150'],
            'department' => ['nullable', 'string', 'max:150'],
            'passing_year' => ['required', 'integer', 'between:2005,2040'],
            'score_type' => ['required', 'in:CGPA,Percentage'],
            'score_value' => ['required', 'numeric', 'min:0', 'max:100'],
            'is_current' => ['nullable', 'boolean'],
        ]);

        if ($validated['score_type'] === 'CGPA' && (float) $validated['score_value'] > 10) {
            return back()->withInput()->withErrors(['score_value' => 'CGPA cannot exceed 10.00.']);
        }

        $validated['is_current'] = $request->boolean('is_current');
        $educationRecord->update($validated);

        return redirect()->route('student.education.index')->with('success', 'Academic record updated successfully.');
    }

    public function destroy(EducationRecord $educationRecord)
    {
        $profile = $this->getProfile();
        abort_unless($educationRecord->student_profile_id === $profile->id, 403);

        $educationRecord->delete();

        return redirect()->route('student.education.index')->with('success', 'Academic record deleted.');
    }
}
