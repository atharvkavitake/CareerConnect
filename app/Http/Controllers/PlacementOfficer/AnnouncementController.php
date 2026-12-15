<?php

namespace App\Http\Controllers\PlacementOfficer;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\PlacementDrive;
use App\Models\User;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with(['creator', 'drive'])
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->paginate(10);

        $drives = PlacementDrive::orderByDesc('drive_date')->get();

        return view('dashboards.placement-officer.announcements', compact('announcements', 'drives'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'audience' => ['required', Rule::in(['all', 'students', 'recruiters', 'eligible_students'])],
            'placement_drive_id' => ['nullable', 'exists:placement_drives,id'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        $announcement = Announcement::create([
            'created_by' => $request->user()->id,
            'placement_drive_id' => $validated['placement_drive_id'] ?? null,
            'title' => $validated['title'],
            'message' => $validated['message'],
            'audience' => $validated['audience'],
            'is_pinned' => $request->boolean('is_pinned'),
            'published_at' => now(),
        ]);

        // Notify targeted users
        $recipients = User::where('status', 'active')
            ->when($validated['audience'] === 'students', fn ($q) => $q->whereHas('role', fn ($r) => $r->where('slug', 'student')))
            ->when($validated['audience'] === 'eligible_students', fn ($q) => $q->whereHas('studentProfile', fn ($sp) => $sp->where('is_placement_eligible', true)))
            ->when($validated['audience'] === 'recruiters', fn ($q) => $q->whereHas('role', fn ($r) => $r->where('slug', 'recruiter')))
            ->when($validated['audience'] === 'all', fn ($q) => $q->whereHas('role', fn ($r) => $r->whereIn('slug', ['student', 'recruiter'])))
            ->get();

        foreach ($recipients as $recipient) {
            $actionUrl = $recipient->hasRole('student') ? route('dashboard.student') : route('dashboard.recruiter');
            $recipient->notify(new CareerConnectNotification(
                'Announcement: ' . $announcement->title,
                $announcement->message,
                'announcement',
                $actionUrl
            ));
        }

        ActivityLogger::log('announcement.published', "Published announcement '{$announcement->title}' to {$announcement->audience}.", $announcement);

        return back()->with('success', 'Announcement published and notifications sent!');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        ActivityLogger::log('announcement.deleted', "Deleted announcement '{$announcement->title}'.");

        return back()->with('success', 'Announcement deleted.');
    }
}
