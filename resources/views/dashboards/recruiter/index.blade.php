@extends('layouts.app')

@section('title', 'Recruiter Dashboard')
@section('page-title', 'Recruiter Dashboard')

@section('content')
<div class="space-y-6">
    @if(!$company)
        <div class="rounded-xl border border-amber-200 dark:border-amber-500/30 bg-amber-50 dark:bg-amber-500/15 p-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-amber-900 dark:text-amber-200">Complete Your Company Profile</h2>
                <p class="text-sm text-amber-800 dark:text-amber-300 mt-0.5">Set up your company profile so the Placement Office can verify your organization.</p>
            </div>
            <a href="{{ route('recruiter.company.edit') }}" class="cc-btn-primary px-4 py-2 text-xs">Setup Company Profile</a>
        </div>
    @else
        <div class="cc-card p-5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                @if($company->logo_path)
                    <img src="{{ route('companies.logo', $company) }}" alt="Logo" class="w-14 h-14 rounded-2xl object-cover border border-slate-200 dark:border-slate-700">
                @else
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-500/15 text-blue-700 dark:text-blue-400 font-bold text-lg flex items-center justify-center border border-blue-100 dark:border-blue-500/30">
                        {{ strtoupper(substr($company->name, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">{{ $company->name }}</h2>
                        <x-status-badge :status="$company->verification_status" />
                        @if($company->is_suspended)<x-status-badge status="suspended" />@endif
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $company->industry ?? 'Industry not specified' }} &bull; {{ $company->city ?? 'Location not set' }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('recruiter.company.edit') }}" class="cc-btn-secondary px-3.5 py-2 text-xs">Edit Company</a>
                @if($company->isVerifiedAndActive())
                    <a href="{{ route('recruiter.jobs.create') }}" class="cc-btn-primary px-4 py-2 text-xs">+ Post New Job</a>
                    <a href="{{ route('recruiter.jobs.create', ['type' => 'internship']) }}" class="cc-btn-teal px-4 py-2 text-xs">+ Post Internship</a>
                @endif
            </div>
        </div>
    @endif

    <!-- Analytics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <x-stat-card title="Total Jobs" :value="$stats['total_jobs']" subtitle="{{ $stats['active_jobs'] }} active" accent="blue" :href="route('recruiter.jobs.index')" />
        <x-stat-card title="Total Internships" :value="$stats['total_internships']" accent="teal" :href="route('recruiter.internships.index')" />
        <x-stat-card title="Total Applicants" :value="$stats['total_applicants']" accent="indigo" :href="route('recruiter.applications.index')" />
        <x-stat-card title="Shortlisted" :value="$stats['shortlisted']" accent="amber" :href="route('recruiter.applications.index', ['status' => 'shortlisted'])" />
        <x-stat-card title="Interviews" :value="$stats['interviews_scheduled']" subtitle="Upcoming rounds" accent="blue" :href="route('recruiter.interviews.index')" />
        <x-stat-card title="Selected / Hired" :value="$stats['selected']" subtitle="{{ $stats['offers_accepted'] }} accepted" accent="emerald" :href="route('recruiter.offers.index')" />
    </div>

    <!-- Job Performance Overview -->
    @if(isset($jobPerformance) && $jobPerformance->isNotEmpty())
        <div class="cc-card p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Job Performance Overview</h3>
                <a href="{{ route('recruiter.jobs.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">Manage All &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="border-b border-slate-200 dark:border-slate-700 text-[11px] uppercase text-slate-500 dark:text-slate-400">
                        <tr>
                            <th class="py-2.5 pr-4">Role</th>
                            <th class="py-2.5 pr-4">Type</th>
                            <th class="py-2.5 pr-4">Status</th>
                            <th class="py-2.5 pr-4">Applicants</th>
                            <th class="py-2.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70">
                        @foreach($jobPerformance as $jp)
                            <tr>
                                <td class="py-3 pr-4 font-bold text-slate-900 dark:text-white">{{ $jp->title }}</td>
                                <td class="py-3 pr-4"><x-status-badge :status="$jp->employment_type" /></td>
                                <td class="py-3 pr-4"><x-status-badge :status="$jp->status" /></td>
                                <td class="py-3 pr-4 font-bold text-blue-600 dark:text-blue-400">{{ $jp->applications_count }}</td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('recruiter.applications.index', ['job_id' => $jp->id]) }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">View Applicants</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Applications -->
        <div class="cc-card p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Recent Applications</h3>
                <a href="{{ route('recruiter.applications.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">View All &rarr;</a>
            </div>
            @forelse($recentApplications as $app)
                <div class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <a href="{{ route('recruiter.applications.show', $app) }}" class="text-sm font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 truncate block">
                            {{ $app->studentProfile->user->name }}
                        </a>
                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $app->job->title }} &bull; {{ $app->created_at->diffForHumans() }}</p>
                    </div>
                    <x-status-badge :status="$app->status" />
                </div>
            @empty
                <p class="text-sm text-slate-500 py-4 text-center">No applications received yet.</p>
            @endforelse
        </div>

        <!-- Upcoming Interviews -->
        <div class="cc-card p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Upcoming Interviews</h3>
                <a href="{{ route('recruiter.interviews.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">Manage All &rarr;</a>
            </div>
            @forelse($upcomingInterviews as $interview)
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $interview->application->studentProfile->user->name }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $interview->application->job->title }} &bull; {{ $interview->round_name }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-xs font-bold text-blue-600 dark:text-blue-400">{{ $interview->scheduled_at->format('d M, h:i A') }}</p>
                        <x-status-badge :status="$interview->status" />
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 py-4 text-center">No upcoming interviews scheduled.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
