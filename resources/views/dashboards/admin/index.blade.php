@extends('layouts.app')

@section('title', 'Super Admin Dashboard')
@section('page-title', 'Super Admin Control Center')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Total Users" :value="$stats['total_users']" subtitle="{{ $stats['total_officers'] }} placement officers" accent="blue" :href="route('admin.users.index')" />
        <x-stat-card title="Total Students" :value="$stats['total_students']" accent="indigo" :href="route('admin.users.index')" />
        <x-stat-card title="Total Recruiters" :value="$stats['total_recruiters']" accent="blue" :href="route('admin.users.index')" />
        <x-stat-card title="Total Companies" :value="$stats['total_companies']" accent="amber" :href="route('admin.companies.index')" />
        <x-stat-card title="Total Jobs" :value="$stats['total_jobs']" accent="indigo" :href="route('admin.jobs.index')" />
        <x-stat-card title="Total Internships" :value="$stats['total_internships']" accent="blue" :href="route('admin.jobs.index')" />
        <x-stat-card title="Total Applications" :value="$stats['total_applications']" accent="amber" :href="route('admin.reports.index')" />
        <x-stat-card title="Total Placements" :value="$stats['total_placements']" accent="emerald" :href="route('admin.reports.index')" />
    </div>

    <!-- Verification & Quick Admin Overview -->
    @if(isset($verificationBreakdown))
        <div class="cc-card p-5 grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
            <div class="p-3 rounded-xl bg-emerald-50 dark:bg-emerald-500/15">
                <p class="text-xl font-extrabold text-emerald-700 dark:text-emerald-300">{{ $verificationBreakdown['approved'] }}</p>
                <p class="text-xs font-semibold text-emerald-800 dark:text-emerald-200">Verified Companies</p>
            </div>
            <div class="p-3 rounded-xl bg-amber-50 dark:bg-amber-500/15">
                <p class="text-xl font-extrabold text-amber-700 dark:text-amber-300">{{ $verificationBreakdown['pending'] }}</p>
                <p class="text-xs font-semibold text-amber-800 dark:text-amber-200">Pending Review</p>
            </div>
            <div class="p-3 rounded-xl bg-rose-50 dark:bg-rose-500/15">
                <p class="text-xl font-extrabold text-rose-700 dark:text-rose-300">{{ $verificationBreakdown['rejected'] }}</p>
                <p class="text-xs font-semibold text-rose-800 dark:text-rose-200">Rejected</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-100 dark:bg-slate-800">
                <p class="text-xl font-extrabold text-slate-700 dark:text-slate-200">{{ $verificationBreakdown['suspended'] }}</p>
                <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">Suspended</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Pending Company Verifications</h3>
                <a href="{{ route('admin.companies.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Manage All &rarr;</a>
            </div>
            @forelse($pendingCompanies as $company)
                <div class="p-3.5 rounded-lg border border-slate-200 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-slate-900">{{ $company->name }}</p>
                        <p class="text-xs text-slate-500">{{ $company->email }} &bull; {{ $company->industry ?? 'N/A' }}</p>
                    </div>
                    <a href="{{ route('admin.companies.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold">Review</a>
                </div>
            @empty
                <p class="text-sm text-slate-500 py-4 text-center">No pending companies.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Recent System Activity</h3>
                <a href="{{ route('admin.logs.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Full Audit Log &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentLogs as $log)
                    <div class="py-2.5 text-xs">
                        <p class="font-semibold text-slate-900">{{ $log->description }}</p>
                        <p class="text-slate-400 mt-0.5">{{ $log->user?->name ?? 'System' }} &bull; {{ $log->action }} &bull; {{ $log->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-4 text-center">No activity logged yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
