@extends('layouts.app')

@section('title', $drive->title)
@section('page-title', 'Placement Drive Details')

@section('content')
<div class="space-y-6">
    <div class="cc-card p-6 space-y-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ $drive->title }}</h2>
                    <x-status-badge :status="$drive->status" />
                    @if($registration)
                        <x-status-badge :status="$registration->status" />
                    @endif
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    Drive Date: {{ $drive->drive_date->format('d M Y') }}
                    &bull; Mode: {{ ucfirst($drive->mode) }}
                    @if($drive->venue) &bull; Venue: {{ $drive->venue }} @endif
                    @if($drive->registration_deadline) &bull; Register by {{ $drive->registration_deadline->format('d M Y') }} @endif
                </p>
            </div>

            @if(!$registration && $eligibility['eligible'] && in_array($drive->status, ['upcoming', 'ongoing']))
                <form method="POST" action="{{ route('student.drives.register', $drive) }}">
                    @csrf
                    <button type="submit" class="cc-btn-primary px-5 py-2.5 text-xs">Register for Drive</button>
                </form>
            @endif
        </div>

        @if($drive->description)
            <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $drive->description }}</p>
        @endif

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-50 dark:bg-slate-900/70 rounded-xl p-4 text-xs">
            <div><strong>Minimum CGPA:</strong><br>{{ $drive->min_cgpa ?? 'No minimum' }}</div>
            <div><strong>Max Backlogs:</strong><br>{{ $drive->max_backlogs ?? 'Any' }}</div>
            <div><strong>Departments:</strong><br>{{ !empty($drive->eligible_departments) ? implode(', ', $drive->eligible_departments) : 'All Departments' }}</div>
            <div><strong>Graduation Years:</strong><br>{{ !empty($drive->eligible_graduation_years) ? implode(', ', $drive->eligible_graduation_years) : 'All Years' }}</div>
        </div>

        @if(!$eligibility['eligible'] && !$registration)
            <div class="rounded-xl border border-rose-200 dark:border-rose-500/30 bg-rose-50 dark:bg-rose-500/15 p-3 text-xs text-rose-800 dark:text-rose-200">
                <strong>Not Eligible:</strong> {{ implode(' ', $eligibility['reasons']) }}
            </div>
        @endif
    </div>

    <div class="cc-card p-6 space-y-4">
        <h3 class="text-base font-bold text-slate-900 dark:text-white">Participating Companies ({{ $drive->companies->count() }})</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($drive->companies as $company)
                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 space-y-2">
                    <div class="flex items-center gap-3">
                        @if($company->logo_path)
                            <img src="{{ route('companies.logo', $company) }}" alt="{{ $company->name }}" class="w-10 h-10 rounded-lg border border-slate-200 dark:border-slate-700 shrink-0">
                        @endif
                        <div>
                            <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $company->name }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $company->city }} &bull; {{ $company->industry }}</p>
                        </div>
                    </div>
                    <a href="{{ route('student.jobs.index', ['company_id' => $company->id]) }}" class="inline-block text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                        View Company Roles &rarr;
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
