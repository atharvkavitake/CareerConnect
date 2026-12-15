@extends('layouts.app')

@section('title', $student->user->name)
@section('page-title', 'Student Profile & Eligibility')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $student->user->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $student->user->email }} &bull; {{ $student->phone ?? 'No phone' }}</p>
                    <p class="text-xs text-slate-500 mt-1">Enrollment: {{ $student->enrollment_number ?? 'Not provided' }}</p>
                </div>
                @if($student->resume)
                    <a href="{{ route('placement.students.resume', $student) }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">
                        Download Resume
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-50 rounded-xl p-4 text-xs">
                <div><strong>Department:</strong><br>{{ $student->department ?? 'N/A' }}</div>
                <div><strong>Course:</strong><br>{{ $student->course ?? 'N/A' }}</div>
                <div><strong>Graduation Year:</strong><br>{{ $student->graduation_year ?? 'N/A' }}</div>
                <div><strong>CGPA / Backlogs:</strong><br>{{ $student->cgpa ?? 'N/A' }} / {{ $student->active_backlogs }}</div>
            </div>

            @if($student->skills->isNotEmpty())
                <div>
                    <h3 class="text-sm font-bold text-slate-900 mb-2">Skills</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($student->skills as $skill)
                            <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-800 text-xs font-semibold">
                                {{ $skill->name }} ({{ $skill->pivot->proficiency_level }})
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($student->educationRecords->isNotEmpty())
                <div>
                    <h3 class="text-sm font-bold text-slate-900 mb-2">Academic History</h3>
                    <div class="space-y-2">
                        @foreach($student->educationRecords as $edu)
                            <div class="p-3 rounded-lg border border-slate-200 text-xs flex justify-between">
                                <span><strong>{{ $edu->degree }}</strong> &mdash; {{ $edu->institution_name }}</span>
                                <span>{{ $edu->score_value }} {{ $edu->score_type }} ({{ $edu->passing_year }})</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-3">
            <h3 class="text-base font-bold text-slate-900">Applications ({{ $student->applications->count() }})</h3>
            @forelse($student->applications as $app)
                <div class="p-3 rounded-lg border border-slate-200 flex items-center justify-between text-xs">
                    <div>
                        <p class="font-bold text-slate-900">{{ $app->job->title }}</p>
                        <p class="text-slate-500">{{ $app->job->company->name }} &bull; {{ $app->created_at->format('d M Y') }}</p>
                    </div>
                    <x-status-badge :status="$app->status" />
                </div>
            @empty
                <p class="text-sm text-slate-500">No applications yet.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 h-fit space-y-4">
        <h3 class="text-base font-bold text-slate-900">Manage Placement Eligibility</h3>
        <form method="POST" action="{{ route('placement.students.eligibility', $student) }}" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Placement Eligibility</label>
                <select name="is_placement_eligible" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="1" @selected($student->is_placement_eligible)>Eligible for Placements</option>
                    <option value="0" @selected(!$student->is_placement_eligible)>Ineligible / Restricted</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Placement Status</label>
                <select name="placement_status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="unplaced" @selected($student->placement_status === 'unplaced')>Unplaced</option>
                    <option value="placed" @selected($student->placement_status === 'placed')>Placed</option>
                    <option value="opted_out" @selected($student->placement_status === 'opted_out')>Opted Out</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Active Backlogs</label>
                <input type="number" name="active_backlogs" min="0" max="50" value="{{ $student->active_backlogs }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Remarks</label>
                <textarea name="eligibility_remarks" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">{{ $student->eligibility_remarks }}</textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
                Save Eligibility
            </button>
        </form>
    </div>
</div>
@endsection
