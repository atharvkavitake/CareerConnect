@extends('layouts.public')

@section('title', $job->title . ' | CareerConnect')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 cc-card p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 dark:border-slate-700 pb-5">
                <div class="flex items-center gap-4">
                    @if($job->company->logo_path)
                        <img src="{{ route('companies.logo', $job->company) }}" alt="{{ $job->company->name }}" class="w-14 h-14 rounded-2xl border border-slate-200 dark:border-slate-700 shrink-0">
                    @endif
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ $job->title }}</h1>
                            <x-status-badge :status="$job->employment_type" />
                        </div>
                        <p class="text-sm font-semibold text-blue-600 dark:text-blue-400 mt-1">{{ $job->company->name }} &bull; {{ $job->company->industry }}</p>
                    </div>
                </div>

                @auth
                    @if(auth()->user()->hasRole('student'))
                        <a href="{{ route('student.jobs.show', $job) }}" class="cc-btn-primary px-5 py-2.5 text-sm">Apply in Student Portal &rarr;</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="cc-btn-primary px-5 py-2.5 text-sm">Login as Student to Apply</a>
                @endauth
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-50 dark:bg-slate-900/70 rounded-xl p-4 text-xs">
                <div><p class="text-slate-500">Location</p><p class="font-bold mt-0.5">{{ $job->location ?? 'India' }}</p></div>
                <div><p class="text-slate-500">Work Mode</p><p class="font-bold mt-0.5">{{ ucfirst($job->work_mode ?? 'onsite') }}</p></div>
                <div><p class="text-slate-500">Experience</p><p class="font-bold mt-0.5">{{ $job->experience_level ?? 'Fresher' }}</p></div>
                <div><p class="text-slate-500">Deadline</p><p class="font-bold mt-0.5">{{ $job->application_deadline?->format('d M Y') ?? 'Open' }}</p></div>
                @if($job->duration)
                    <div><p class="text-slate-500">Duration</p><p class="font-bold mt-0.5">{{ $job->duration }}</p></div>
                @endif
                @if($job->stipend)
                    <div><p class="text-slate-500">Stipend</p><p class="font-bold text-emerald-600 dark:text-emerald-400 mt-0.5">&#8377;{{ number_format((float)$job->stipend) }}/mo</p></div>
                @elseif($job->salary_min || $job->salary_max)
                    <div class="col-span-2"><p class="text-slate-500">Salary Range</p><p class="font-bold text-emerald-600 dark:text-emerald-400 mt-0.5">&#8377;{{ number_format((float)$job->salary_min) }} - &#8377;{{ number_format((float)$job->salary_max) }} / yr</p></div>
                @endif
                <div><p class="text-slate-500">Vacancies</p><p class="font-bold mt-0.5">{{ $job->openings }}</p></div>
            </div>

            <div class="space-y-4 text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white mb-1.5">Description</h2>
                    <div class="whitespace-pre-line">{{ $job->description }}</div>
                </div>
                @if($job->responsibilities)
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white mb-1.5">Responsibilities</h2>
                        <div class="whitespace-pre-line">{{ $job->responsibilities }}</div>
                    </div>
                @endif
                @if($job->requirements)
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white mb-1.5">Required Qualifications &amp; Skills</h2>
                        <div class="whitespace-pre-line">{{ $job->requirements }}</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            @if($job->eligibility)
                <div class="cc-card p-6 space-y-2 text-xs">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Eligibility Criteria</h3>
                    @if($job->eligibility->min_cgpa)<p><strong>Min CGPA:</strong> {{ $job->eligibility->min_cgpa }}</p>@endif
                    @if($job->eligibility->max_backlogs !== null)<p><strong>Max Active Backlogs:</strong> {{ $job->eligibility->max_backlogs }}</p>@endif
                    @if(!empty($job->eligibility->eligible_graduation_years))<p><strong>Graduation Years:</strong> {{ implode(', ', $job->eligibility->eligible_graduation_years) }}</p>@endif
                    @if($job->eligibility->additional_notes)<p class="text-slate-500 dark:text-slate-400">{{ $job->eligibility->additional_notes }}</p>@endif
                </div>
            @endif

            <div class="cc-card p-6 space-y-2 text-xs">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">About {{ $job->company->name }}</h3>
                <p class="text-slate-600 dark:text-slate-300">{{ $job->company->description }}</p>
                <p><strong>Location:</strong> {{ $job->company->city }}, {{ $job->company->state }}</p>
                @if($job->company->website)
                    <p><a href="{{ $job->company->website }}" target="_blank" rel="noopener noreferrer" class="text-blue-600 dark:text-blue-400 hover:underline">{{ $job->company->website }}</a></p>
                @endif
            </div>

            @if($similarJobs->isNotEmpty())
                <div class="cc-card p-6 space-y-3">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Similar Opportunities</h3>
                    @foreach($similarJobs as $sim)
                        <a href="{{ route('public.jobs.show', $sim) }}" class="block p-3 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-blue-500 transition">
                            <p class="text-xs font-bold text-slate-900 dark:text-white">{{ $sim->title }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $sim->company->name }} &bull; {{ $sim->location }}</p>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
