@extends('layouts.app')

@section('title', 'Manage Jobs')
@section('page-title', 'Job & Opportunity Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('recruiter.jobs.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search job title..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Statuses</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                <option value="closed" @selected(request('status') === 'closed')>Closed</option>
            </select>
            <select name="employment_type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Types</option>
                <option value="full_time" @selected(request('employment_type') === 'full_time')>Full Time</option>
                <option value="part_time" @selected(request('employment_type') === 'part_time')>Part Time</option>
                <option value="internship" @selected(request('employment_type') === 'internship')>Internship</option>
                <option value="contract" @selected(request('employment_type') === 'contract')>Contract</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Filter</button>
        </form>

        @if($company->isVerifiedAndActive())
            <a href="{{ route('recruiter.jobs.create') }}" class="px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                + Post New Job
            </a>
        @else
            <span class="px-3.5 py-2 rounded-lg bg-amber-50 text-amber-800 text-xs font-semibold border border-amber-200">
                Company approval required to post jobs
            </span>
        @endif
    </div>

    @if($jobs->isEmpty())
        <x-empty-state title="No jobs posted yet" description="Create a job or internship opportunity to start receiving student applications." />
    @else
        <div class="space-y-4">
            @foreach($jobs as $job)
                <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-lg font-bold text-slate-900">{{ $job->title }}</h3>
                            <x-status-badge :status="$job->status" />
                            <x-status-badge :status="$job->employment_type" />
                            @if($job->moderation_status !== 'approved')
                                <x-status-badge :status="$job->moderation_status" />
                            @endif
                        </div>
                        <p class="text-xs text-slate-500">
                            {{ $job->location ?? 'Location Flexible' }} &bull; Openings: {{ $job->openings }}
                            &bull; Deadline: {{ $job->application_deadline?->format('d M Y') ?? 'Open' }}
                            &bull; <strong class="text-blue-700">{{ $job->applications_count }} Applicant(s)</strong>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('recruiter.applications.index', ['job_id' => $job->id]) }}"
                           class="px-3.5 py-2 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                            Applicants ({{ $job->applications_count }})
                        </a>

                        @if($job->status !== 'published')
                            <form method="POST" action="{{ route('recruiter.jobs.status', $job) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="published">
                                <button type="submit" class="px-3.5 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 cursor-pointer">Publish</button>
                            </form>
                        @endif

                        @if($job->status === 'published')
                            <form method="POST" action="{{ route('recruiter.jobs.status', $job) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="closed">
                                <button type="submit" class="px-3.5 py-2 rounded-lg bg-amber-600 text-white text-xs font-semibold hover:bg-amber-700 cursor-pointer">Close</button>
                            </form>
                        @endif

                        <a href="{{ route('recruiter.jobs.edit', $job) }}" class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Edit
                        </a>

                        <form method="POST" action="{{ route('recruiter.jobs.destroy', $job) }}" onsubmit="return confirm('Delete this job?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3.5 py-2 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold hover:bg-rose-100 cursor-pointer">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $jobs->links() }}</div>
    @endif
</div>
@endsection
