@extends('layouts.app')

@section('title', 'Placement Reports')
@section('page-title', 'Placement Analytics & Reports')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Comprehensive campus placement statistics and exportable reports.</p>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('placement.reports.csv') }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                Export CSV
            </a>
            <a href="{{ route('placement.reports.excel') }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold">
                Export Excel (.xls)
            </a>
            <a href="{{ route('placement.reports.print') }}" target="_blank" class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                Printable PDF Report
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Registered Students" :value="$totalRegistered" subtitle="{{ $eligibleStudents }} eligible" accent="blue" />
        <x-stat-card title="Students Placed" :value="$placedStudents" subtitle="{{ $unplacedStudents }} eligible unplaced" accent="emerald" />
        <x-stat-card title="Placement Percentage" :value="$placementPercentage . '%'" accent="indigo" />
        <x-stat-card title="Highest / Avg Package" :value="'₹' . number_format($highestPackage, 0)" :subtitle="'Avg: ₹' . number_format($averagePackage, 0)" accent="amber" />
    </div>

    <!-- Department-wise stats -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        <h3 class="text-base font-bold text-slate-900">Department-Wise Placement Statistics</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-2.5">Department</th>
                        <th class="px-4 py-2.5">Total Students</th>
                        <th class="px-4 py-2.5">Eligible</th>
                        <th class="px-4 py-2.5">Placed</th>
                        <th class="px-4 py-2.5">Placement %</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($departmentStats as $row)
                        @php $pct = $row->eligible_count > 0 ? round(($row->placed_count / $row->eligible_count) * 100, 1) : 0; @endphp
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $row->department_name }}</td>
                            <td class="px-4 py-3">{{ $row->total_students }}</td>
                            <td class="px-4 py-3">{{ $row->eligible_count }}</td>
                            <td class="px-4 py-3 font-bold text-emerald-700">{{ $row->placed_count }}</td>
                            <td class="px-4 py-3 font-semibold text-blue-700">{{ $pct }}%</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-4 text-center text-slate-500">No student data available.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Company-wise stats -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        <h3 class="text-base font-bold text-slate-900">Company-Wise Recruitment Statistics</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-2.5">Company</th>
                        <th class="px-4 py-2.5">Jobs</th>
                        <th class="px-4 py-2.5">Applications</th>
                        <th class="px-4 py-2.5">Offers Sent</th>
                        <th class="px-4 py-2.5">Accepted</th>
                        <th class="px-4 py-2.5">Highest Package</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($companyStats as $comp)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $comp->name }}</td>
                            <td class="px-4 py-3">{{ $comp->jobs_count }}</td>
                            <td class="px-4 py-3">{{ $comp->applications_count }}</td>
                            <td class="px-4 py-3">{{ $comp->total_offers_count }}</td>
                            <td class="px-4 py-3 font-bold text-emerald-700">{{ $comp->accepted_offers_count }}</td>
                            <td class="px-4 py-3">&#8377;{{ number_format((float)($comp->max_package ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-4 text-center text-slate-500">No approved companies yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
