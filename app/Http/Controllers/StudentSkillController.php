<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\StudentProfile;
use Illuminate\Http\Request;

class StudentSkillController extends Controller
{
    public function edit()
    {
        abort_unless(auth()->user()->role?->slug === 'student', 403);

        $profile = StudentProfile::firstOrCreate(['user_id' => auth()->id()]);

        $skills = Skill::orderBy('category')
            ->orderBy('name')
            ->get();

        $selectedSkills = $profile->skills()
            ->pluck('student_skills.proficiency_level', 'skills.id')
            ->toArray();

        return view('dashboards.student.skills', compact('skills', 'selectedSkills'));
    }

    public function update(Request $request)
    {
        abort_unless(auth()->user()->role?->slug === 'student', 403);

        $profile = StudentProfile::firstOrCreate(['user_id' => auth()->id()]);

        $validated = $request->validate([
            'skills' => ['nullable', 'array'],
            'skills.*' => ['required', 'string', 'in:Beginner,Intermediate,Advanced'],
        ]);

        $selectedSkills = $validated['skills'] ?? [];
        $skillIds = array_map('intval', array_keys($selectedSkills));

        if (count($skillIds) !== Skill::whereIn('id', $skillIds)->count()) {
            return back()
                ->withErrors(['skills' => 'One or more selected skills are invalid.'])
                ->withInput();
        }

        $syncData = [];
        foreach ($selectedSkills as $skillId => $level) {
            $syncData[$skillId] = ['proficiency_level' => $level];
        }

        $profile->skills()->sync($syncData);

        return redirect()
            ->route('student.skills.edit')
            ->with('success', 'Your skills have been saved successfully!');
    }

    public function storeCustom(Request $request)
    {
        abort_unless(auth()->user()->role?->slug === 'student', 403);

        $profile = StudentProfile::firstOrCreate(['user_id' => auth()->id()]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'in:Technical,Programming,Database,AI/ML,Web Development,Tools,Soft Skills'],
            'proficiency_level' => ['required', 'in:Beginner,Intermediate,Advanced'],
        ]);

        $skill = Skill::firstOrCreate(
            ['name' => trim($validated['name'])],
            ['category' => $validated['category']]
        );

        $profile->skills()->syncWithoutDetaching([
            $skill->id => ['proficiency_level' => $validated['proficiency_level']],
        ]);

        return redirect()
            ->route('student.skills.edit')
            ->with('success', "Skill '{$skill->name}' added to your profile!");
    }
}
