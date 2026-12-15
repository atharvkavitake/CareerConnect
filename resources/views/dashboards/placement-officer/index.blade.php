@extends('layouts.app')

@section('title', 'Placement Officer Dashboard')
@section('page-title', 'Placement Administration & Analytics')

@section('content')
<div class="space-y-6">
    <!-- KPI Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Total Students" :value="$totalStudents" subtitle="{{ $eligibleStudents }} eligible" accent="blue" :href="route('placement.students.index')" />
        <x-stat-card title="Companies" :value="$totalCompanies" subtitle="{{ $verifiedCompanies }} verified &bull; {{ $pendingCompanies }} pending" accent="indigo" :href="route('placement.companies.index')" />
        <x-stat-card title="Active Placement Drives" :value="$upcomingDrives" subtitle="{{ $totalDrives }} total drives" accent="amber" :href="route('placement.drives.index')" />
        <x-stat-card title="Total Applications" :value="$totalApplications" subtitle="{{ $activeJobs }} active listings" accent="blue" :href="route('placement.applications.index')" />
        <x-stat-card title="Students Placed" :value="$placedStudents" subtitle="{{ $selectedStudents }} selected / {{ $acceptedOffers }} accepted" accent="emerald" :href="route('placement.reports.index')" />
        <x-stat-card title="Placement Percentage" :value="$placementRate . '%'" subtitle="Of eligible students" accent="teal" :href="route('placement.reports.index')" />
        <x-stat-card title="Pending Verifications" :value="$pendingCompanies" subtitle="Companies to review" accent="rose" :href="route('placement.companies.index', ['status' => 'pending'])" />
        <x-stat-card title="Export Reports" value="CSV / XLS" subtitle="Printable PDF ready" accent="indigo" :href="route('placement.reports.index')" />
    </div>

    <!-- Analytics & Charts Grid (6 Charts) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- 1. Department-wise Placements -->
        <div class="cc-card p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">1. Department-Wise Placements</h3>
                <span class="text-[11px] text-slate-500 dark:text-slate-400">Placed / Total</span>
            </div>
            <div class="space-y-3">
                @forelse($departmentStats as $dept)
                    @php $pct = $dept->total_students > 0 ? round(($dept->placed_count / $dept->total_students) * 100) : 0; @endphp
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="font-semibold text-slate-700 dark:text-slate-200 truncate pr-2">{{ $dept->department_name }}</span>
                            <span class="font-bold text-blue-600 dark:text-blue-400 shrink-0">{{ $dept->placed_count }} / {{ $dept->total_students }} ({{ $pct }}%)</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                            <div class="h-full rounded-full bg-blue-600 dark:bg-blue-400 transition-all duration-500" style="width: {{ max($pct, $dept->placed_count > 0 ? 4 : 0) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">No student department data available.</p>
                @endforelse
            </div>
        </div>

        <!-- 2. Monthly Placement Trends -->
        <div class="cc-card p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">2. Monthly Placement Trends (6 Months)</h3>
                <span class="text-[11px] text-slate-500 dark:text-slate-400">Apps &bull; Offers</span>
            </div>
            @php $maxTrend = max(1, $monthlyTrends->max(fn ($m) => max($m['applications'], $m['offers']))); @endphp
            <div class="grid grid-cols-6 gap-2 items-end h-44 pt-4">
                @foreach($monthlyTrends as $m)
                    @php
                        $appH = max(4, round(($m['applications'] / $maxTrend) * 100));
                        $offH = $m['offers'] > 0 ? max(6, round(($m['offers'] / $maxTrend) * 100)) : 2;
                    @endphp
                    <div class="flex flex-col items-center gap-1.5 h-full justify-end">
                        <div class="w-full flex items-end justify-center gap-1 h-32">
                            <div title="Applications: {{ $m['applications'] }}" class="w-3 sm:w-4 rounded-t bg-blue-600 dark:bg-blue-400 transition-all" style="height: {{ $appH }}%"></div>
                            <div title="Offers: {{ $m['offers'] }}" class="w-3 sm:w-4 rounded-t bg-teal-500 dark:bg-teal-400 transition-all" style="height: {{ $offH }}%"></div>
                        </div>
                        <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 text-center leading-tight">{{ $m['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 3. Company-wise Hiring -->
        <div class="cc-card p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">3. Company-Wise Hiring (Top Partners)</h3>
                <span class="text-[11px] text-slate-500 dark:text-slate-400">Accepted / Total Offers</span>
            </div>
            @php $maxComp = max(1, $companyHiring->max('total_offers_count') ?? 1); @endphp
            <div class="space-y-3">
                @forelse($companyHiring as $comp)
                    @php $w = $comp->total_offers_count > 0 ? round(($comp->total_offers_count / $maxComp) * 100) : 0; @endphp
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="font-semibold text-slate-700 dark:text-slate-200 truncate pr-2">{{ $comp->name }}</span>
                            <span class="font-bold text-emerald-600 dark:text-emerald-400 shrink-0">{{ $comp->accepted_offers_count }} accepted / {{ $comp->total_offers_count }} offers</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                            <div class="h-full rounded-full bg-emerald-500 dark:bg-emerald-400" style="width: {{ $w }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">No company offer records yet.</p>
                @endforelse
            </div>
        </div>

        <!-- 4. Application Status Distribution -->
        <div class="cc-card p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">4. Application Status Distribution</h3>
                <span class="text-[11px] text-slate-500 dark:text-slate-400">All Submissions</span>
            </div>
            @php $maxStatus = max(1, !empty($statusDistribution) ? max($statusDistribution) : 1); @endphp
            <div class="space-y-2.5">
                @forelse($statusDistribution as $st => $cnt)
                    <div class="flex items-center gap-3 text-xs">
                        <div class="w-36 shrink-0"><x-status-badge :status="$st" /></div>
                        <div class="flex-1 h-2.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                            <div class="h-full rounded-full bg-indigo-600 dark:bg-indigo-400" style="width: {{ round(($cnt / $maxStatus) * 100) }}%"></div>
                        </div>
                        <span class="w-8 text-right font-bold text-slate-900 dark:text-white">{{ $cnt }}</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">No application records yet.</p>
                @endforelse
            </div>
        </div>

        <!-- 5. Student Placement Statistics -->
        <div class="cc-card p-5 space-y-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">5. Student Placement Statistics</h3>
            @php $stuDenom = max(1, $totalStudents); @endphp
            <div class="grid grid-cols-3 gap-3 text-center">
                <div class="p-3 rounded-xl bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200 dark:border-emerald-500/30">
                    <p class="text-xl font-extrabold text-emerald-700 dark:text-emerald-300">{{ $studentPlacementSummary['placed'] }}</p>
                    <p class="text-[11px] font-semibold text-emerald-800 dark:text-emerald-200">Placed ({{ round(($studentPlacementSummary['placed'] / $stuDenom) * 100, 1) }}%)</p>
                </div>
                <div class="p-3 rounded-xl bg-amber-50 dark:bg-amber-500/15 border border-amber-200 dark:border-amber-500/30">
                    <p class="text-xl font-extrabold text-amber-700 dark:text-amber-300">{{ $studentPlacementSummary['unplaced'] }}</p>
                    <p class="text-[11px] font-semibold text-amber-800 dark:text-amber-200">Unplaced ({{ round(($studentPlacementSummary['unplaced'] / $stuDenom) * 100, 1) }}%)</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    <p class="text-xl font-extrabold text-slate-700 dark:text-slate-200">{{ $studentPlacementSummary['opted_out'] }}</p>
                    <p class="text-[11px] font-semibold text-slate-600 dark:text-slate-300">Opted Out</p>
                </div>
            </div>
            <div class="w-full h-3.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden flex">
                <div class="h-full bg-emerald-500" style="width: {{ round(($studentPlacementSummary['placed'] / $stuDenom) * 100, 1) }}%"></div>
                <div class="h-full bg-amber-400" style="width: {{ round(($studentPlacementSummary['unplaced'] / $stuDenom) * 100, 1) }}%"></div>
                <div class="h-full bg-slate-400" style="width: {{ round(($studentPlacementSummary['opted_out'] / $stuDenom) * 100, 1) }}%"></div>
            </div>
        </div>

        <!-- 6. Salary Package Distribution -->
        <div class="cc-card p-5 space-y-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">6. Salary Package Distribution</h3>
            @php $maxPkg = max(1, max($packageDistribution)); @endphp
            <div class="space-y-2.5">
                @foreach($packageDistribution as $band => $count)
                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-24 font-semibold text-slate-700 dark:text-slate-200 shrink-0">{{ $band }}</span>
                        <div class="flex-1 h-2.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                            <div class="h-full rounded-full bg-teal-500 dark:bg-teal-400" style="width: {{ round(($count / $maxPkg) * 100) }}%"></div>
                        </div>
                        <span class="w-8 text-right font-bold text-slate-900 dark:text-white">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Action Queues -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="cc-card p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Pending Company Verifications</h3>
                <a href="{{ route('placement.companies.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">Manage All &rarr;</a>
            </div>
            @forelse($companiesQueue as $company)
                <div class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $company->name }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $company->email }} &bull; {{ $company->city }}</p>
                    </div>
                    <a href="{{ route('placement.companies.index', ['status' => 'pending']) }}" class="cc-btn-primary px-3 py-1.5 text-xs shrink-0">Review</a>
                </div>
            @empty
                <p class="text-sm text-slate-500 py-4 text-center">No pending company verifications.</p>
            @endforelse
        </div>

        <div class="cc-card p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Upcoming Placement Drives</h3>
                <a href="{{ route('placement.drives.create') }}" class="cc-btn-primary px-3 py-1.5 text-xs">+ Create Drive</a>
            </div>
            @forelse($recentDrives as $drive)
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <a href="{{ route('placement.drives.show', $drive) }}" class="text-sm font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 truncate block">{{ $drive->title }}</a>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $drive->drive_date->format('d M Y') }} &bull; {{ $drive->registrations_count }} registered</p>
                    </div>
                    <x-status-badge :status="$drive->status" />
                </div>
            @empty
                <p class="text-sm text-slate-500 py-4 text-center">No placement drives created yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
