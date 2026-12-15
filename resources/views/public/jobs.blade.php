@extends('layouts.public')

@section('title', 'Browse Jobs | CareerConnect')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">Browse Campus Jobs</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Search verified roles across Kolhapur, Pune, Bengaluru, and Mumbai.</p>
    </div>

    <form method="GET" action="{{ route('public.jobs.index') }}" class="cc-card p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Keyword, skill, title..." class="rounded-xl border px-3.5 py-2 text-sm">
        <input type="text" name="company" value="{{ request('company') }}" placeholder="Company name..." class="rounded-xl border px-3.5 py-2 text-sm">
        <input type="text" name="location" value="{{ request('location') }}" placeholder="City / Location..." class="rounded-xl border px-3.5 py-2 text-sm">
        <select name="industry" class="rounded-xl border px-3 py-2 text-sm">
            <option value="">All Industries</option>
            @foreach($industries as $ind)
                <option value="{{ $ind }}" @selected(request('industry') === $ind)>{{ $ind }}</option>
            @endforeach
        </select>
        <select name="employment_type" class="rounded-xl border px-3 py-2 text-sm">
            <option value="">All Job Types</option>
            <option value="full_time" @selected(request('employment_type') === 'full_time')>Full Time</option>
            <option value="part_time" @selected(request('employment_type') === 'part_time')>Part Time</option>
            <option value="contract" @selected(request('employment_type') === 'contract')>Contract</option>
            <option value="internship" @selected(request('employment_type') === 'internship')>Internship</option>
        </select>

        <input type="number" name="min_salary" value="{{ request('min_salary') }}" min="0" placeholder="Min Salary / Stipend" class="rounded-xl border px-3.5 py-2 text-sm">
        <select name="experience_level" class="rounded-xl border px-3 py-2 text-sm">
            <option value="">All Experience Levels</option>
            @foreach(['Fresher', '0-1 Years', '1-3 Years', '3-5 Years', '5+ Years'] as $lvl)
                <option value="{{ $lvl }}" @selected(request('experience_level') === $lvl)>{{ $lvl }}</option>
            @endforeach
        </select>
        <select name="skill" class="rounded-xl border px-3 py-2 text-sm">
            <option value="">Filter by Skill</option>
            @foreach($skills as $sk)
                <option value="{{ $sk }}" @selected(request('skill') === $sk)>{{ $sk }}</option>
            @endforeach
        </select>
        <select name="sort" class="rounded-xl border px-3 py-2 text-sm">
            <option value="latest" @selected(request('sort') === 'latest')>Sort: Newest</option>
            <option value="salary_desc" @selected(request('sort') === 'salary_desc')>Sort: Highest Salary</option>
            <option value="deadline" @selected(request('sort') === 'deadline')>Sort: Closing Soon</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="cc-btn-primary flex-1 py-2 text-xs">Apply Filters</button>
            <a href="{{ route('public.jobs.index') }}" class="cc-btn-secondary px-3 py-2 text-xs">Reset</a>
        </div>
    </form>

    @if($jobs->isEmpty())
        <x-empty-state title="No matching jobs found" description="Try broadening your keyword, location, or salary filters." />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($jobs as $job)
                <div class="cc-card cc-card-hover p-5 flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($job->company->logo_path)
                                    <img src="{{ route('companies.logo', $job->company) }}" alt="{{ $job->company->name }}" class="w-11 h-11 rounded-xl border border-slate-200 dark:border-slate-700 shrink-0">
                                @else
                                    <div class="w-11 h-11 rounded-xl bg-blue-50 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($job->company->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <a href="{{ route('public.jobs.show', $job) }}" class="text-base font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 block truncate">
                                        {{ $job->title }}
                                    </a>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $job->company->name }}</p>
                                </div>
                            </div>
                            <x-status-badge :status="$job->employment_type" />
                        </div>

                        <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600 dark:text-slate-300">
                            <span>{{ $job->location ?? 'India' }}</span>
                            <span>{{ $job->experience_level ?? 'Fresher' }}</span>
                            @if($job->stipend)
                                <span class="font-semibold text-emerald-700 dark:text-emerald-400">&#8377;{{ number_format((float)$job->stipend) }}/mo</span>
                            @elseif($job->salary_min || $job->salary_max)
                                <span class="font-semibold text-emerald-700 dark:text-emerald-400">&#8377;{{ number_format((float)$job->salary_min) }} - &#8377;{{ number_format((float)$job->salary_max) }}</span>
                            @endif
                        </div>

                        @if($job->requirements)
                            <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2">{{ $job->requirements }}</p>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between gap-2">
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">
                            Deadline: {{ $job->application_deadline?->format('d M Y') ?? 'Open' }}
                        </span>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('public.jobs.show', $job) }}" class="cc-btn-secondary px-3 py-1.5 text-xs">Details</a>
                            @auth
                                @if(auth()->user()->hasRole('student'))
                                    <a href="{{ route('student.jobs.show', $job) }}" class="cc-btn-primary px-3 py-1.5 text-xs">Apply Now</a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="cc-btn-primary px-3 py-1.5 text-xs">Apply Now</a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $jobs->links() }}</div>
    @endif
</div>
@endsection
