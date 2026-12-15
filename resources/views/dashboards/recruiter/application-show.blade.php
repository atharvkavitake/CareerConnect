@extends('layouts.app')

@section('title', 'Candidate Review')
@section('page-title', 'Candidate Application Review')

@section('content')
@php
    $student = $application->studentProfile;
    $user = $student->user;
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Candidate Profile -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-xl font-extrabold text-slate-900">{{ $user->name }}</h2>
                        <x-status-badge :status="$application->status" />
                    </div>
                    <p class="text-sm text-slate-500">{{ $user->email }} &bull; {{ $student->phone ?? 'No phone' }}</p>
                    <p class="text-xs text-blue-600 font-semibold mt-1">Applied for: {{ $application->job->title }}</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @if($application->resume_snapshot_path || $student->resume)
                        <a href="{{ route('recruiter.applications.resume.preview', $application) }}" target="_blank"
                           class="px-3.5 py-2 rounded-lg border border-blue-200 bg-blue-50 text-blue-700 text-xs font-semibold">
                            Preview Resume
                        </a>
                        <a href="{{ route('recruiter.applications.resume.download', $application) }}"
                           class="px-3.5 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">
                            Download Resume
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-50 rounded-xl p-4 text-xs">
                <div><strong>Department:</strong><br>{{ $student->department ?? 'N/A' }}</div>
                <div><strong>Course:</strong><br>{{ $student->course ?? 'N/A' }}</div>
                <div><strong>Graduation Year:</strong><br>{{ $student->graduation_year ?? 'N/A' }}</div>
                <div><strong>CGPA / Backlogs:</strong><br>{{ $student->cgpa ?? 'N/A' }} / {{ $student->active_backlogs }}</div>
            </div>

            @if($application->cover_letter)
                <div>
                    <h3 class="text-sm font-bold text-slate-900 mb-1">Cover Letter</h3>
                    <p class="text-sm text-slate-600 whitespace-pre-line bg-slate-50 rounded-lg p-3.5">{{ $application->cover_letter }}</p>
                </div>
            @endif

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
                    <h3 class="text-sm font-bold text-slate-900 mb-2">Education History</h3>
                    <div class="space-y-2">
                        @foreach($student->educationRecords as $edu)
                            <div class="p-3 rounded-lg border border-slate-200 text-xs flex justify-between">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $edu->degree }} &mdash; {{ $edu->institution_name }}</p>
                                    <p class="text-slate-500">{{ $edu->department }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-slate-900">{{ $edu->score_value }} {{ $edu->score_type }}</p>
                                    <p class="text-slate-500">Class of {{ $edu->passing_year }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Interviews & Feedback -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <h3 class="text-base font-bold text-slate-900">Interviews &amp; Evaluations</h3>
            @forelse($application->interviews as $interview)
                <div class="p-4 rounded-xl border border-slate-200 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="font-bold text-slate-900 text-sm">{{ $interview->round_name }} ({{ ucwords(str_replace('_', ' ', $interview->interview_type)) }})</p>
                            <p class="text-xs text-slate-500">{{ $interview->scheduled_at->format('d M Y, h:i A') }} &bull; {{ $interview->duration_minutes }} mins</p>
                        </div>
                        <div class="flex gap-1.5">
                            <x-status-badge :status="$interview->status" />
                            <x-status-badge :status="$interview->result" />
                        </div>
                    </div>

                    @if($interview->feedback)
                        <div class="p-3 rounded-lg bg-slate-50 text-xs text-slate-700">
                            <strong>Feedback ({{ $interview->feedback->overall_rating }}/5):</strong> {{ $interview->feedback->comments }}
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">No interviews scheduled for this candidate yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Actions Column -->
    <div class="space-y-6">
        <!-- Update Application Status -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
            <h3 class="text-sm font-bold text-slate-900">Update Application Status</h3>
            <form method="POST" action="{{ route('recruiter.applications.status', $application) }}" class="space-y-3">
                @csrf
                @method('PATCH')
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach(['applied', 'under_review', 'shortlisted', 'interview_scheduled', 'selected', 'offered', 'rejected'] as $st)
                        <option value="{{ $st }}" @selected($application->status === $st)>{{ \App\Models\Application::STATUSES[$st] }}</option>
                    @endforeach
                </select>
                <textarea name="status_remarks" rows="2" placeholder="Remarks for candidate..."
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">{{ old('status_remarks', $application->status_remarks) }}</textarea>
                <button type="submit" class="w-full py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
                    Update Status
                </button>
            </form>
        </div>

        <!-- Schedule Interview -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
            <h3 class="text-sm font-bold text-slate-900">Schedule Interview</h3>
            <form method="POST" action="{{ route('recruiter.interviews.store', $application) }}" class="space-y-3">
                @csrf
                <input type="text" name="round_name" value="Technical Interview" required placeholder="Round name"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <select name="interview_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs bg-white">
                    @foreach(\App\Models\Interview::TYPES as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>
                <input type="datetime-local" name="scheduled_at" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <input type="number" name="duration_minutes" value="45" min="10" max="480" required placeholder="Duration (mins)"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <input type="url" name="meeting_link" placeholder="Meeting Link (https://...)"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <input type="text" name="location" placeholder="Location / Room (if in-person)"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <textarea name="instructions" rows="2" placeholder="Instructions for candidate..."
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs"></textarea>
                <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold cursor-pointer">
                    Schedule Interview
                </button>
            </form>
        </div>

        <!-- Generate Offer -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
            <h3 class="text-sm font-bold text-slate-900">Issue Placement Offer</h3>
            @if($application->offer)
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-xs space-y-1">
                    <p class="font-bold text-emerald-900">Offer Already Issued</p>
                    <p>Package: &#8377;{{ number_format((float)$application->offer->salary_package, 2) }}</p>
                    <p>Status: <x-status-badge :status="$application->offer->status" /></p>
                </div>
            @else
                <form method="POST" action="{{ route('recruiter.offers.store', $application) }}" class="space-y-3">
                    @csrf
                    <input type="text" name="job_title" value="{{ $application->job->title }}" required placeholder="Offered Job Title"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <input type="number" step="0.01" min="0" name="salary_package" required placeholder="Annual Salary Package (₹)"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Joining Date *</label>
                        <input type="date" name="joining_date" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Offer Expiry Date</label>
                        <input type="date" name="expiry_date" min="{{ now()->toDateString() }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <input type="text" name="location" value="{{ $application->job->location }}" placeholder="Work Location"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <textarea name="terms" rows="2" placeholder="Offer terms & conditions..."
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs"></textarea>
                    <button type="submit" class="w-full py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">
                        Send Offer to Student
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
