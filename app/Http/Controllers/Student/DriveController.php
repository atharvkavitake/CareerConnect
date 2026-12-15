<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\DriveRegistration;
use App\Models\PlacementDrive;
use App\Models\StudentProfile;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class DriveController extends Controller
{
    public function index(Request $request)
    {
        $profile = StudentProfile::firstOrCreate(['user_id' => $request->user()->id]);

        $drives = PlacementDrive::with(['companies'])
            ->whereIn('status', ['upcoming', 'ongoing', 'completed'])
            ->orderBy('drive_date')
            ->paginate(10);

        $registeredDriveIds = DriveRegistration::where('student_profile_id', $profile->id)
            ->pluck('status', 'placement_drive_id')
            ->toArray();

        return view('dashboards.student.drives', compact('drives', 'profile', 'registeredDriveIds'));
    }

    public function show(Request $request, PlacementDrive $drive)
    {
        $profile = StudentProfile::firstOrCreate(['user_id' => $request->user()->id]);
        $drive->load(['companies.jobs' => fn ($q) => $q->visibleToStudents()]);
        $eligibility = $drive->isEligibleFor($profile);
        $registration = DriveRegistration::where('placement_drive_id', $drive->id)
            ->where('student_profile_id', $profile->id)
            ->first();

        return view('dashboards.student.drive-details', compact('drive', 'profile', 'eligibility', 'registration'));
    }

    public function register(Request $request, PlacementDrive $drive)
    {
        $profile = $request->user()->studentProfile;
        if (! $profile) {
            return redirect()->route('student.profile.edit')
                ->withErrors(['profile' => 'Please complete your profile before registering for placement drives.']);
        }

        if (! in_array($drive->status, ['upcoming', 'ongoing'], true)) {
            return back()->withErrors(['drive' => 'This placement drive is no longer open for registration.']);
        }

        if ($drive->registration_deadline && $drive->registration_deadline->lt(now()->startOfDay())) {
            return back()->withErrors(['drive' => 'Registration deadline for this drive has passed.']);
        }

        $eligibility = $drive->isEligibleFor($profile);
        if (! $eligibility['eligible']) {
            return back()->withErrors(['eligibility' => implode(' ', $eligibility['reasons'])]);
        }

        $already = DriveRegistration::where('placement_drive_id', $drive->id)
            ->where('student_profile_id', $profile->id)
            ->exists();

        if ($already) {
            return back()->withErrors(['drive' => 'You are already registered for this placement drive.']);
        }

        $registration = DriveRegistration::create([
            'placement_drive_id' => $drive->id,
            'student_profile_id' => $profile->id,
            'status' => 'registered',
        ]);

        $request->user()->notify(new CareerConnectNotification(
            'Placement Drive Registration Confirmed',
            "You are registered for {$drive->title} on {$drive->drive_date->format('d M Y')}.",
            'drive',
            route('student.drives.index')
        ));

        ActivityLogger::log('drive.registered', "{$request->user()->name} registered for drive {$drive->title}.", $registration);

        return back()->with('success', "Registered for {$drive->title} successfully!");
    }
}
