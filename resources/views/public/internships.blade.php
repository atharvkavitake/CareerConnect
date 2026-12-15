@extends('layouts.public')

@section('title', 'Explore Internships | CareerConnect')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div>
        <span class="inline-flex items-center rounded-full bg-teal-50 dark:bg-teal-500/15 px-3 py-1 text-xs font-bold text-teal-700 dark:text-teal-300">Early Career &amp; PPO Opportunities</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white mt-2">Browse Campus Internships</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Filter verified internships by stipend, duration, work mode, and required skills.</p>
    </div>

    <form method="GET" action="{{ route('public.internships.index') }}" class="cc-card p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Internship role or company..." class="lg:col-span-2 rounded-xl border px-3.5 py-2 text-sm">
        <input type="text" name="location" value="{{ request('location') }}" placeholder="City / Location" class="rounded-xl border px-3.5 py-2 text-sm">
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
        <input type="number" name="min_stipend" value="{{ request('min_stipend') }}" min="0" placeholder="Min Stipend (₹/mo)" class="rounded-xl border px-3.5 py-2 text-sm">

        <div class="lg:col-span-4">
            <select name="skill" class="w-full sm:w-64 rounded-xl border px-3 py-2 text-sm">
                <option value="">Filter by Skill</option>
                @foreach($skills as $sk)
                    <option value="{{ $sk }}" @selected(request('skill') === $sk)>{{ $sk }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2 flex gap-2 justify-end">
            <a href="{{ route('public.internships.index') }}" class="cc-btn-secondary px-4 py-2 text-xs">Reset</a>
            <button type="submit" class="cc-btn-primary px-5 py-2 text-xs">Search Internships</button>
        </div>
    </form>

    @if($internships->isEmpty())
        <x-empty-state title="No internships found" description="Adjust your stipend, duration, or location filters." />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($internships as $intern)
                <div class="cc-card cc-card-hover p-5 flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($intern->company->logo_path)
                                    <img src="{{ route('companies.logo', $intern->company) }}" alt="{{ $intern->company->name }}" class="w-11 h-11 rounded-xl border border-slate-200 dark:border-slate-700 shrink-0">
                                @else
                                    <div class="w-11 h-11 rounded-xl bg-teal-50 dark:bg-teal-500/15 text-teal-600 dark:text-teal-400 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($intern->company->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <a href="{{ route('public.jobs.show', $intern) }}" class="text-base font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 block truncate">
                                        {{ $intern->title }}
                                    </a>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $intern->company->name }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full bg-teal-50 dark:bg-teal-500/15 text-teal-700 dark:text-teal-300 text-xs font-semibold shrink-0">
                                {{ $intern->duration ?? 'Flexible' }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 dark:bg-slate-900/60 rounded-xl p-3">
                            <div><span class="text-slate-500">Stipend:</span> <strong class="text-emerald-700 dark:text-emerald-400">{{ $intern->stipend ? '₹' . number_format((float)$intern->stipend) . '/mo' : 'Competitive' }}</strong></div>
                            <div><span class="text-slate-500">Mode:</span> <strong>{{ ucfirst($intern->work_mode ?? 'onsite') }}</strong></div>
                            <div class="col-span-2 truncate"><span class="text-slate-500">Location:</span> <strong>{{ $intern->location ?? 'India' }}</strong></div>
                        </div>

                        @if($intern->requirements)
                            <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2">{{ $intern->requirements }}</p>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between gap-2">
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Apply by {{ $intern->application_deadline?->format('d M Y') ?? 'Open' }}</span>
                        <a href="{{ auth()->check() && auth()->user()->hasRole('student') ? route('student.jobs.show', $intern) : route('public.jobs.show', $intern) }}"
                           class="cc-btn-primary px-3.5 py-1.5 text-xs">
                            Apply Now
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $internships->links() }}</div>
    @endif
</div>
@endsection
