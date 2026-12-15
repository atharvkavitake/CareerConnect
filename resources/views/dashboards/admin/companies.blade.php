@extends('layouts.app')

@section('title', 'Company Management')
@section('page-title', 'Company Verification & Governance')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form method="GET" action="{{ route('admin.companies.index') }}" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search company..." class="flex-1 min-w-[200px] rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Statuses</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Filter</button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse($companies as $company)
            <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="text-base font-bold text-slate-900">{{ $company->name }}</h3>
                        <x-status-badge :status="$company->verification_status" />
                        @if($company->is_suspended)
                            <x-status-badge status="suspended" />
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-1">{{ $company->email }} &bull; Recruiters: {{ $company->users_count }} &bull; Jobs: {{ $company->jobs_count }}</p>
                </div>

                <form method="POST" action="{{ route('admin.companies.update', $company) }}" class="flex flex-wrap items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="verification_remarks" value="{{ $company->verification_remarks }}" placeholder="Remarks..." class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                    @if($company->verification_status !== 'approved')
                        <button type="submit" name="action" value="approve" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold cursor-pointer">Approve</button>
                    @endif
                    @if($company->verification_status !== 'rejected')
                        <button type="submit" name="action" value="reject" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-semibold cursor-pointer">Reject</button>
                    @endif
                    @if(!$company->is_suspended)
                        <button type="submit" name="action" value="suspend" class="px-3 py-1.5 rounded-lg bg-amber-600 text-white text-xs font-semibold cursor-pointer">Suspend</button>
                    @else
                        <button type="submit" name="action" value="unsuspend" class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Unsuspend</button>
                    @endif
                </form>
            </div>
        @empty
            <x-empty-state title="No companies found" description="Registered companies will appear here." />
        @endforelse
    </div>
    <div>{{ $companies->links() }}</div>
</div>
@endsection
