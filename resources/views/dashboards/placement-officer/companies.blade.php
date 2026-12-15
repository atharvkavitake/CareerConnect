@extends('layouts.app')

@section('title', 'Company & Recruiter Verification')
@section('page-title', 'Recruiter & Company Management')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form method="GET" action="{{ route('placement.companies.index') }}" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search company name or email..."
                   class="flex-1 min-w-[200px] rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Statuses</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Filter</button>
        </form>
    </div>

    @if($companies->isEmpty())
        <x-empty-state title="No companies found" description="Registered companies awaiting verification will appear here." />
    @else
        <div class="space-y-4">
            @foreach($companies as $company)
                <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-lg font-bold text-slate-900">{{ $company->name }}</h3>
                                <x-status-badge :status="$company->verification_status" />
                                @if($company->is_suspended)
                                    <x-status-badge status="suspended" />
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 mt-1">
                                {{ $company->email }} &bull; {{ $company->phone ?? 'No phone' }} &bull; {{ $company->industry ?? 'Industry N/A' }} &bull; {{ $company->city ?? 'Location N/A' }}
                            </p>
                            <p class="text-xs text-slate-500 mt-0.5">Recruiters: {{ $company->users->pluck('name')->join(', ') ?: 'None' }} &bull; Jobs Posted: {{ $company->jobs_count }}</p>
                        </div>
                    </div>

                    @if($company->description)
                        <p class="text-sm text-slate-600">{{ $company->description }}</p>
                    @endif

                    <form method="POST" action="{{ route('placement.companies.update', $company) }}" class="pt-3 border-t border-slate-100 space-y-3">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="verification_remarks" value="{{ $company->verification_remarks }}" placeholder="Verification or moderation remarks..."
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        <div class="flex flex-wrap gap-2">
                            @if($company->verification_status !== 'approved')
                                <button type="submit" name="action" value="approve" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">
                                    Approve Company
                                </button>
                            @endif
                            @if($company->verification_status !== 'rejected')
                                <button type="submit" name="action" value="reject" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">
                                    Reject Company
                                </button>
                            @endif
                            @if(!$company->is_suspended)
                                <button type="submit" name="action" value="suspend" class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold cursor-pointer">
                                    Suspend
                                </button>
                            @else
                                <button type="submit" name="action" value="unsuspend" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
                                    Unsuspend
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
        <div>{{ $companies->links() }}</div>
    @endif
</div>
@endsection
