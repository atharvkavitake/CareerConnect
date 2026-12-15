@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('page-title', 'Student Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner + Profile Completion -->
    <div class="rounded-2xl bg-[#172554] dark:bg-slate-900 border border-blue-900/40 dark:border-slate-800 p-6 text-white shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-1.5">
            <p class="text-xs font-bold uppercase tracking-wider text-teal-300">Student Placement Portal</p>
            <h2 class="text-2xl font-extrabold">Welcome back, {{ auth()->user()->name }}!</h2>
            <p class="text-sm text-blue-100/90">
                Placement Status: <strong class="uppercase text-white">{{ $profile?->placement_status ?? 'Unplaced' }}</strong>
                &bull; Eligibility: <strong class="text-teal-300">{{ ($profile?->is_placement_eligible ?? true) ? 'Eligible' : 'Restricted' }}</strong>
            </p>
            <div class="pt-2 flex flex-wrap gap-2">
                <a href="{{ route('student.jobs.index') }}" class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-xs font-semibold transition">Browse Jobs</a>
                <a href="{{ route('student.internships.index') }}" class="px-3.5 py-1.5 rounded-lg bg-teal-500 hover:bg-teal-400 text-slate-950 text-xs font-bold transition">Browse Internships</a>
                <a href="{{ route('student.resume.edit') }}" class="px-3.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-semibold transition">Update Resume</a>
            </div>
        </div>

        <div class="bg-white/10 rounded-xl p-4 min-w-[250px] space-y-2">
            <div class="flex items-center justify-between text-xs font-bold">
                <span>Profile Completion</span>
                <span class="text-teal-300">{{ $completion }}%</span>
            </div>
            <div class="w-full h-2.5 rounded-full bg-white/20 overflow-hidden">
                <div class="h-full bg-teal-400 rounded-full transition-all duration-500" style="width: {{ $completion }}%"></div>
            </div>
            <a href="{{ route('student.profile.edit') }}" class="inline-block text-xs font-semibold text-blue-200 hover:text-white underline">
                Complete your profile &rarr;
            </a>
        </div>
    </div>

    <!-- Dashboard Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <x-stat-card title="Total Applications" :value="$applicationsCount" subtitle="Submitted" accent="blue" :href="route('student.applications.index')" />
        <x-stat-card title="Shortlisted" :value="$shortlistedCount" subtitle="Active pipeline" accent="indigo" :href="route('student.applications.index')" />
        <x-stat-card title="Upcoming Interviews" :value="$upcomingInterviews->count()" subtitle="Scheduled" accent="amber" :href="route('student.interviews.index')" />
        <x-stat-card title="Received Offers" :value="$receivedOffersCount" subtitle="{{ $pendingOffers->count() }} pending" accent="emerald" :href="route('student.offers.index')" />
        <x-stat-card title="Available Jobs" :value="$availableJobsCount" subtitle="Openings" accent="blue" :href="route('student.jobs.index')" />
        <x-stat-card title="Internships" :value="$availableInternshipsCount" subtitle="Openings" accent="teal" :href="route('student.internships.index')" />
    </div>

    @if($pendingOffers->isNotEmpty())
        <div class="rounded-xl border border-emerald-200 dark:border-emerald-500/30 bg-emerald-50 dark:bg-emerald-500/15 p-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-emerald-900 dark:text-emerald-200">You have {{ $pendingOffers->count() }} pending placement offer(s)!</h3>
                <p class="text-xs text-emerald-700 dark:text-emerald-300 mt-0.5">Review compensation, joining date, and respond before expiry.</p>
            </div>
            <a href="{{ route('student.offers.index') }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">Review Offers</a>
        </div>
    @endif

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Recommended Jobs -->
            <div class="cc-card p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Recommended Jobs</h3>
                    <a href="{{ route('student.jobs.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">View All &rarr;</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @forelse($recentJobs as $job)
                        <a href="{{ route('student.jobs.show', $job) }}" class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-blue-500 transition flex flex-col justify-between gap-2">
                            <div class="flex items-start gap-3">
                                @if($job->company->logo_path)
                                    <img src="{{ route('companies.logo', $job->company) }}" alt="{{ $job->company->name }}" class="w-9 h-9 rounded-lg border border-slate-200 dark:border-slate-700 shrink-0">
                                @endif
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $job->title }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $job->company->name }}</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400 pt-1">
                                <span>{{ $job->location ?? 'India' }}</span>
                                <x-status-badge :status="$job->employment_type" />
                            </div>
                        </a>
                    @empty
                        <p class="text-sm text-slate-500 col-span-2 text-center py-4">No jobs available right now.</p>
                    @endforelse
                </div>
            </div>

            <!-- Recommended Internships -->
            <div class="cc-card p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Recommended Internships</h3>
                    <a href="{{ route('student.internships.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">View All &rarr;</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @forelse($recentInternships as $intern)
                        <a href="{{ route('student.jobs.show', $intern) }}" class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-teal-500 transition space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $intern->title }}</p>
                                <span class="text-[11px] font-semibold text-teal-600 dark:text-teal-400 shrink-0">{{ $intern->duration ?? 'Internship' }}</span>
                            </div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $intern->company->name }} &bull; {{ $intern->location }}</p>
                            <p class="text-xs font-semibold text-emerald-700 dark:text-emerald-400">
                                {{ $intern->stipend ? '₹' . number_format((float)$intern->stipend) . '/mo' : 'Competitive Stipend' }}
                            </p>
                        </a>
                    @empty
                        <p class="text-sm text-slate-500 col-span-2 text-center py-4">No internships available right now.</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="cc-card p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Recent Applications</h3>
                    <a href="{{ route('student.applications.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">Track All &rarr;</a>
                </div>
                @forelse($recentApplications as $app)
                    <div class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $app->job->title }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $app->job->company->name }} &bull; {{ $app->created_at->format('d M Y') }}</p>
                        </div>
                        <x-status-badge :status="$app->status" />
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-3 text-center">You have not applied to any jobs yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Right Sidebar Column -->
        <div class="space-y-6">
            <!-- Application Status Overview -->
            <div class="cc-card p-5 space-y-3">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Application Status Overview</h3>
                @if(empty($statusBreakdown))
                    <p class="text-xs text-slate-500 dark:text-slate-400">Apply to jobs to track stage metrics.</p>
                @else
                    <div class="space-y-2 text-xs">
                        @foreach($statusBreakdown as $st => $count)
                            <div class="flex items-center justify-between py-1 border-b border-slate-100 dark:border-slate-700/70">
                                <x-status-badge :status="$st" />
                                <span class="font-bold text-slate-900 dark:text-white">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Upcoming Interviews -->
            <div class="cc-card p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Upcoming Interviews</h3>
                    <a href="{{ route('student.interviews.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">All</a>
                </div>
                @forelse($upcomingInterviews as $interview)
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700">
                        <p class="text-xs font-bold text-slate-900 dark:text-white">{{ $interview->application->job->title }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $interview->application->job->company->name }} &bull; {{ $interview->round_name }}</p>
                        <p class="text-xs font-semibold text-blue-600 dark:text-blue-400 mt-1">{{ $interview->scheduled_at->format('d M Y, h:i A') }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 dark:text-slate-400">No upcoming interviews scheduled.</p>
                @endforelse
            </div>

            <!-- Recent Notifications -->
            <div class="cc-card p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Recent Notifications</h3>
                    <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">View All</a>
                </div>
                @forelse($recentNotifications as $notif)
                    <div class="p-3 rounded-xl border border-slate-200 dark:border-slate-700 {{ $notif->read_at ? '' : 'bg-blue-50/50 dark:bg-blue-500/10' }}">
                        <p class="text-xs font-bold text-slate-900 dark:text-white">{{ $notif->data['title'] ?? 'Update' }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 mt-0.5">{{ $notif->data['message'] ?? '' }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 dark:text-slate-400">No notifications yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
