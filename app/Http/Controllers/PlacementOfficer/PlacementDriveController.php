<?php

namespace App\Http\Controllers\PlacementOfficer;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Department;
use App\Models\DriveRegistration;
use App\Models\PlacementDrive;
use App\Models\User;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PlacementDriveController extends Controller
{
    public function index()
    {
        $drives = PlacementDrive::with(['companies'])
            ->withCount('registrations')
            ->orderByDesc('drive_date')
            ->paginate(10);

        return view('dashboards.placement-officer.drives.index', compact('drives'));
    }

    public function create()
    {
        $companies = Company::where('verification_status', 'approved')->where('is_suspended', false)->orderBy('name')->get();
        $departments = Department::where('is_active', true)->orderBy('name')->get();

        return view('dashboards.placement-officer.drives.create', compact('companies', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateDrive($request);

        $drive = DB::transaction(function () use ($validated, $request) {
            $drive = PlacementDrive::create([
                'created_by' => $request->user()->id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'drive_date' => $validated['drive_date'],
                'end_date' => $validated['end_date'] ?? null,
                'venue' => $validated['venue'] ?? null,
                'mode' => $validated['mode'],
                'min_cgpa' => $validated['min_cgpa'] ?? null,
                'max_backlogs' => $validated['max_backlogs'] ?? null,
                'eligible_departments' => ! empty($validated['eligible_departments']) ? array_values($validated['eligible_departments']) : null,
                'eligible_graduation_years' => $this->parseYears($validated['eligible_graduation_years'] ?? null),
                'registration_deadline' => $validated['registration_deadline'] ?? null,
                'status' => $validated['status'],
            ]);

            if (! empty($validated['company_ids'])) {
                $drive->companies()->sync($validated['company_ids']);
            }

            return $drive;
        });

        // Notify active students
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))
            ->where('status', 'active')
            ->get();

        foreach ($students as $student) {
            $student->notify(new CareerConnectNotification(
                'New Placement Drive Announced',
                "{$drive->title} scheduled on {$drive->drive_date->format('d M Y')}.",
                'drive',
                route('student.drives.index')
            ));
        }

        ActivityLogger::log('drive.created', "Created placement drive '{$drive->title}'.", $drive);

        return redirect()->route('placement.drives.index')->with('success', 'Placement drive created and students notified!');
    }

    public function show(PlacementDrive $drive)
    {
        $drive->load(['companies', 'registrations.studentProfile.user']);

        return view('dashboards.placement-officer.drives.show', compact('drive'));
    }

    public function edit(PlacementDrive $drive)
    {
        $drive->load('companies');
        $companies = Company::where('verification_status', 'approved')->where('is_suspended', false)->orderBy('name')->get();
        $departments = Department::where('is_active', true)->orderBy('name')->get();

        return view('dashboards.placement-officer.drives.edit', compact('drive', 'companies', 'departments'));
    }

    public function update(Request $request, PlacementDrive $drive)
    {
        $validated = $this->validateDrive($request);

        DB::transaction(function () use ($drive, $validated) {
            $drive->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'drive_date' => $validated['drive_date'],
                'end_date' => $validated['end_date'] ?? null,
                'venue' => $validated['venue'] ?? null,
                'mode' => $validated['mode'],
                'min_cgpa' => $validated['min_cgpa'] ?? null,
                'max_backlogs' => $validated['max_backlogs'] ?? null,
                'eligible_departments' => ! empty($validated['eligible_departments']) ? array_values($validated['eligible_departments']) : null,
                'eligible_graduation_years' => $this->parseYears($validated['eligible_graduation_years'] ?? null),
                'registration_deadline' => $validated['registration_deadline'] ?? null,
                'status' => $validated['status'],
            ]);

            $drive->companies()->sync($validated['company_ids'] ?? []);
        });

        ActivityLogger::log('drive.updated', "Updated placement drive '{$drive->title}'.", $drive);

        return redirect()->route('placement.drives.index')->with('success', 'Placement drive updated.');
    }

    public function destroy(PlacementDrive $drive)
    {
        $title = $drive->title;
        $drive->delete();
        ActivityLogger::log('drive.deleted', "Deleted placement drive '{$title}'.");

        return redirect()->route('placement.drives.index')->with('success', 'Placement drive deleted.');
    }

    public function updateRegistration(Request $request, DriveRegistration $registration)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['registered', 'attended', 'shortlisted', 'selected', 'cancelled'])],
        ]);

        $registration->update($validated);

        return back()->with('success', 'Student drive registration status updated.');
    }

    private function validateDrive(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'drive_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:drive_date'],
            'venue' => ['nullable', 'string', 'max:255'],
            'mode' => ['required', Rule::in(['onsite', 'online', 'hybrid'])],
            'min_cgpa' => ['nullable', 'numeric', 'between:0,10'],
            'max_backlogs' => ['nullable', 'integer', 'min:0', 'max:50'],
            'eligible_departments' => ['nullable', 'array'],
            'eligible_departments.*' => ['string', 'max:255'],
            'eligible_graduation_years' => ['nullable', 'string', 'max:255'],
            'registration_deadline' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['upcoming', 'ongoing', 'completed', 'cancelled'])],
            'company_ids' => ['nullable', 'array'],
            'company_ids.*' => ['exists:companies,id'],
        ]);
    }

    private function parseYears(?string $raw): ?array
    {
        if (! $raw) {
            return null;
        }
        $years = array_values(array_filter(array_map(fn ($v) => (int) trim($v), explode(',', $raw))));

        return $years ?: null;
    }
}
