<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Models\ResumeHistory;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentResumeController extends Controller
{
    public function edit()
    {
        abort_unless(auth()->user()->role?->slug === 'student', 403);

        $profile = StudentProfile::firstOrCreate(['user_id' => auth()->id()]);
        $resume = $profile->resume;
        $histories = $profile->resumeHistories()->get();

        return view('dashboards.student.resume', compact('resume', 'histories'));
    }

    public function update(Request $request)
    {
        abort_unless(auth()->user()->role?->slug === 'student', 403);

        $profile = StudentProfile::firstOrCreate(['user_id' => auth()->id()]);

        $request->validate([
            'resume' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $file = $request->file('resume');
        $path = $file->store('resumes', 'local');
        $originalName = $file->getClientOriginalName();
        $mimeType = $file->getMimeType();
        $fileSize = $file->getSize();

        DB::transaction(function () use ($profile, $path, $originalName, $mimeType, $fileSize) {
            ResumeHistory::where('student_profile_id', $profile->id)
                ->update(['is_active' => false]);

            Resume::updateOrCreate(
                ['student_profile_id' => $profile->id],
                [
                    'file_path' => $path,
                    'original_name' => $originalName,
                    'mime_type' => $mimeType,
                    'file_size' => $fileSize,
                ]
            );

            ResumeHistory::create([
                'student_profile_id' => $profile->id,
                'file_path' => $path,
                'original_name' => $originalName,
                'mime_type' => $mimeType,
                'file_size' => $fileSize,
                'is_active' => true,
            ]);
        });

        return redirect()
            ->route('student.resume.edit')
            ->with('success', 'Your resume has been uploaded successfully!');
    }

    public function preview()
    {
        abort_unless(auth()->user()->role?->slug === 'student', 403);

        $profile = auth()->user()->studentProfile;
        abort_unless($profile && $profile->resume, 404);

        $resume = $profile->resume;
        abort_unless(Storage::disk('local')->exists($resume->file_path), 404);

        return Storage::disk('local')->response($resume->file_path, $resume->original_name, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function download()
    {
        abort_unless(auth()->user()->role?->slug === 'student', 403);

        $profile = auth()->user()->studentProfile;
        abort_unless($profile && $profile->resume, 404);

        $resume = $profile->resume;
        abort_unless(Storage::disk('local')->exists($resume->file_path), 404);

        return Storage::disk('local')->download($resume->file_path, $resume->original_name);
    }

    public function destroy()
    {
        abort_unless(auth()->user()->role?->slug === 'student', 403);

        $profile = auth()->user()->studentProfile;

        if ($profile && $profile->resume) {
            $activePath = $profile->resume->file_path;
            $inHistory = ResumeHistory::where('student_profile_id', $profile->id)
                ->where('file_path', $activePath)
                ->exists();

            if (! $inHistory) {
                Storage::disk('local')->delete($activePath);
            }

            ResumeHistory::where('student_profile_id', $profile->id)
                ->update(['is_active' => false]);

            $profile->resume->delete();
        }

        return redirect()
            ->route('student.resume.edit')
            ->with('success', 'Active resume removed successfully!');
    }

    public function destroyHistory(ResumeHistory $resumeHistory)
    {
        abort_unless(auth()->user()->role?->slug === 'student', 403);
        $profile = auth()->user()->studentProfile;
        abort_unless($profile && $resumeHistory->student_profile_id === $profile->id, 403);

        if ($resumeHistory->is_active && $profile->resume) {
            $profile->resume->delete();
        }

        if (Storage::disk('local')->exists($resumeHistory->file_path)) {
            Storage::disk('local')->delete($resumeHistory->file_path);
        }

        $resumeHistory->delete();

        return redirect()->route('student.resume.edit')->with('success', 'Resume history entry deleted.');
    }
}
