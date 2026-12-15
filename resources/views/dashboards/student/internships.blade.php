@extends('layouts.app')

@section('title', 'Browse Internships')
@section('page-title', 'Campus Internships')

@section('content')
<div class="space-y-6">
    <div class="cc-card p-5">
        <form method="GET" action="{{ route('student.internships.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Internship title, skill, company..."
                   class="lg:col-span-2 rounded-xl border px-3.5 py-2 text-sm">
            <input type="text" name="location" value="{{ request('location') }}" placeholder="Location"
                   class="rounded-xl border px-3.5 py-2 text-sm">
            <select name="duration" class="rounded-xl border px-3 py-2 text-sm">
                <option value="">Any Duration</option>
                <option value="2 Months" @selected(request('duration') === '2 Months')>2 Months</option>
                <option value="3 Months" @selected(request('duration') === '3 Months')>3 Months</option>
                <option value="6 Months" @selected(request('duration') === '6 Months')>6 Months</option>
            </select>
            <select name="work_mode" class="rounded-xl border px-3 py-2 text-sm">
                <option value="">All Work Modes</option>
                <option value="onsite" @selected(request('work_mode') === 'onsite')>On-site</option>
                <option value="hybrid" @selected(request('work_mode') === 'hybrid')>Hybrid</option>
                <option value="remote" @selected(request('work_mode') === 'remote')>Remote</option>
            </select>
            <input type="number" name="min_stipend" value="{{ request('min_stipend') }}" min="0" placeholder="Min Stipend (₹/mo)"
                   class="rounded-xl border px-3.5 py-2 text-sm">

            <select name="skill" class="rounded-xl border px-3 py-2 text-sm">
                <option value="">Required Skill</option>
                @foreach($skills as $sk)
                    <option value="{{ $sk }}" @selected(request('skill') === $sk)>{{ $sk }}</option>
                @endforeach
            </select>
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300 px-1">
                <input type="checkbox" name="eligible_only" value="1" @checked(request('eligible_only')) class="rounded border-slate-300 text-blue-600">
                <span>Eligible only</span>
            </label>
            <div class="lg:col-span-4 flex justify-end gap-2">
                <a href="{{ route('student.internships.index') }}" class="cc-btn-secondary px-4 py-2 text-xs">Reset</a>
                <button type="submit" class="cc-btn-primary px-5 py-2 text-xs">Filter Internships</button>
            </div>
        </form>
    </div>

    @if($internships->isEmpty())
        <x-empty-state title="No internships found" description="Adjust your stipend, duration, or eligibility filters." />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($internships as $intern)
                @php
                    $eligibility = $intern->isEligibleFor($profile);
                    $alreadyApplied = in_array($intern->id, $appliedJobIds, true);
                    $isSaved = in_array($intern->id, $savedJobIds, true);
                @endphp
                <div class="cc-card cc-card-hover p-5 flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($intern->company->logo_path)
                                    <img src="{{ route('companies.logo', $intern->company) }}" alt="{{ $intern->company->name }}" class="w-11 h-11 rounded-xl border border-slate-200 dark:border-slate-700 shrink-0">
                                @endif
                                <div class="min-w-0">
                                    <a href="{{ route('student.jobs.show', $intern) }}" class="text-base font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 block truncate">
                                        {{ $intern->title }}
                                    </a>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $intern->company->name }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full bg-teal-50 dark:bg-teal-500/15 text-teal-700 dark:text-teal-300 text-xs font-semibold shrink-0">
                                {{ $intern->duration ?? 'Internship' }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 dark:bg-slate-900/60 rounded-xl p-3">
                            <div><span class="text-slate-500">Stipend:</span> <strong class="text-emerald-700 dark:text-emerald-400">{{ $intern->stipend ? '₹' . number_format((float)$intern->stipend) . '/mo' : 'Competitive' }}</strong></div>
                            <div><span class="text-slate-500">Mode:</span> <strong>{{ ucfirst($intern->work_mode ?? 'onsite') }}</strong></div>
                            <div class="col-span-2"><span class="text-slate-500">Location:</span> <strong>{{ $intern->location ?? 'Flexible' }}</strong></div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5">
                            @if($alreadyApplied)<x-status-badge status="applied" />@endif
                            @if(!$eligibility['eligible'])<x-status-badge status="ineligible" />@endif
                        </div>
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('student.jobs.save', $intern) }}">
                                @csrf
                                <button type="submit" class="cc-btn-secondary px-3 py-1.5 text-xs">{{ $isSaved ? 'Saved' : 'Save' }}</button>
                            </form>
                            <a href="{{ route('student.jobs.show', $intern) }}" class="cc-btn-primary px-3.5 py-1.5 text-xs">
                                {{ $alreadyApplied ? 'View Status' : 'Apply Now' }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $internships->links() }}</div>
    @endif
</div>
@endsection
