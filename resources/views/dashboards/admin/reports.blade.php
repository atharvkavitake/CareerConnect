@extends('layouts.app')

@section('title', 'System Reports')
@section('page-title', 'Platform System Reports')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-600">Aggregated reports across users, companies, jobs, applications, and placements.</p>
        <a href="{{ route('admin.reports.csv') }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
            Export System CSV
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
            <h3 class="text-sm font-bold text-slate-900">Users by Role</h3>
            @foreach($usersByRole as $role)
                <div class="flex justify-between text-sm border-b border-slate-100 pb-1.5">
                    <span>{{ $role->name }}</span>
                    <strong>{{ $role->users_count }}</strong>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
            <h3 class="text-sm font-bold text-slate-900">Companies by Verification</h3>
            @foreach($companiesByVerification as $row)
                <div class="flex justify-between text-sm border-b border-slate-100 pb-1.5">
                    <span>{{ ucfirst($row->verification_status) }}</span>
                    <strong>{{ $row->total }}</strong>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
            <h3 class="text-sm font-bold text-slate-900">Jobs by Employment Type</h3>
            @foreach($jobsByType as $row)
                <div class="flex justify-between text-sm border-b border-slate-100 pb-1.5">
                    <span>{{ ucwords(str_replace('_', ' ', $row->employment_type)) }}</span>
                    <strong>{{ $row->total }}</strong>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
            <h3 class="text-sm font-bold text-slate-900">Applications by Status</h3>
            @foreach($applicationsByStatus as $row)
                <div class="flex justify-between text-sm border-b border-slate-100 pb-1.5">
                    <span>{{ ucwords(str_replace('_', ' ', $row->status)) }}</span>
                    <strong>{{ $row->total }}</strong>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
            <h3 class="text-sm font-bold text-slate-900">Offers &amp; Compensation</h3>
            @foreach($offersSummary as $row)
                <div class="flex justify-between text-sm border-b border-slate-100 pb-1.5">
                    <span>{{ ucfirst($row->status) }} ({{ $row->total }})</span>
                    <strong>Avg &#8377;{{ number_format((float)$row->avg_pkg) }}</strong>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
            <h3 class="text-sm font-bold text-slate-900">Student Placement Summary</h3>
            <div class="flex justify-between text-sm border-b border-slate-100 pb-1.5">
                <span>Total Student Profiles</span>
                <strong>{{ $totalStudentsCount }}</strong>
            </div>
            <div class="flex justify-between text-sm">
                <span>Placed Students</span>
                <strong class="text-emerald-700">{{ $placedStudentsCount }}</strong>
            </div>
        </div>
    </div>
</div>
@endsection
