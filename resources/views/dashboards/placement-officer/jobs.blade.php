@extends('layouts.app')

@section('title', 'Job Moderation')
@section('page-title', 'Campus Job Moderation')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('placement.jobs.index') }}" class="flex flex-wrap gap-2 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search job or company..."
                   class="flex-1 min-w-[180px] rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Statuses</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                <option value="closed" @selected(request('status') === 'closed')>Closed</option>
            </select>
            <select name="moderation_status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Moderation</option>
                <option value="pending" @selected(request('moderation_status') === 'pending')>Pending</option>
                <option value="approved" @selected(request('moderation_status') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('moderation_status') === 'rejected')>Rejected</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Filter</button>
        </form>

        <form method="POST" action="{{ route('placement.jobs.close-expired') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold cursor-pointer">
                Close Expired Jobs
            </button>
        </form>
    </div>

    @if($jobs->isEmpty())
        <x-empty-state title="No jobs found" description="Jobs posted by recruiters will appear here for moderation." />
    @else
        <div class="space-y-4">
            @foreach($jobs as $job)
                <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-base font-bold text-slate-900">{{ $job->title }}</h3>
                            <x-status-badge :status="$job->status" />
                            <x-status-badge :status="$job->moderation_status" />
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $job->company->name }} &bull; {{ ucwords(str_replace('_', ' ', $job->employment_type)) }}
                            &bull; Deadline: {{ $job->application_deadline?->format('d M Y') ?? 'Open' }}
                            &bull; Applications: {{ $job->applications_count }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('placement.jobs.moderate', $job) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="moderation_remarks" value="{{ $job->moderation_remarks }}" placeholder="Remarks..."
                               class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                        @if($job->moderation_status !== 'approved')
                            <button type="submit" name="action" value="approve" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold cursor-pointer">Approve</button>
                        @endif
                        @if($job->moderation_status !== 'rejected')
                            <button type="submit" name="action" value="reject" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-semibold cursor-pointer">Reject</button>
                        @endif
                        @if($job->status !== 'closed')
                            <button type="submit" name="action" value="close" class="px-3 py-1.5 rounded-lg bg-slate-800 text-white text-xs font-semibold cursor-pointer">Close</button>
                        @endif
                    </form>
                </div>
            @endforeach
        </div>
        <div>{{ $jobs->links() }}</div>
    @endif
</div>
@endsection
