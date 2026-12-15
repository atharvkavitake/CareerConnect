@extends('layouts.app')

@section('title', 'Manage Internships')
@section('page-title', 'Internship Opportunities')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-slate-600">Manage stipend, duration, and applications for your internship programs.</p>
        @if($company->isVerifiedAndActive())
            <a href="{{ route('recruiter.jobs.create', ['type' => 'internship']) }}" class="px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                + Post Internship
            </a>
        @endif
    </div>

    @if($jobs->isEmpty())
        <x-empty-state title="No internships posted yet" description="Create an internship listing with stipend and duration details." />
    @else
        <div class="space-y-4">
            @foreach($jobs as $job)
                <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-lg font-bold text-slate-900">{{ $job->title }}</h3>
                            <x-status-badge :status="$job->status" />
                        </div>
                        <p class="text-xs text-slate-500">
                            Stipend: {{ $job->stipend ? '₹' . number_format((float)$job->stipend) . '/mo' : 'Unpaid / Negotiable' }}
                            &bull; Duration: {{ $job->duration ?? 'Not specified' }}
                            &bull; Location: {{ $job->location ?? 'Flexible' }}
                            &bull; <strong class="text-blue-700">{{ $job->applications_count }} Applicant(s)</strong>
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('recruiter.applications.index', ['job_id' => $job->id]) }}" class="px-3.5 py-2 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold">
                            Applicants ({{ $job->applications_count }})
                        </a>
                        <a href="{{ route('recruiter.jobs.edit', $job) }}" class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700">Edit</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $jobs->links() }}</div>
    @endif
</div>
@endsection
