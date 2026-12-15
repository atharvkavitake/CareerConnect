@extends('layouts.app')

@section('title', 'Saved Jobs')
@section('page-title', 'Saved Jobs & Internships')

@section('content')
<div class="space-y-4">
    @if($savedJobs->isEmpty())
        <x-empty-state title="No saved opportunities" description="Bookmark interesting jobs or internships to review and apply later.">
            <x-slot:action>
                <a href="{{ route('student.jobs.index') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold">Browse Opportunities</a>
            </x-slot:action>
        </x-empty-state>
    @else
        @foreach($savedJobs as $job)
            <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('student.jobs.show', $job) }}" class="text-base font-bold text-slate-900 hover:text-blue-600">{{ $job->title }}</a>
                        <x-status-badge :status="$job->employment_type" />
                    </div>
                    <p class="text-xs text-slate-500 mt-1">{{ $job->company->name }} &bull; {{ $job->location ?? 'Flexible' }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('student.jobs.save', $job) }}">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">Remove</button>
                    </form>
                    <a href="{{ route('student.jobs.show', $job) }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">View</a>
                </div>
            </div>
        @endforeach
        <div>{{ $savedJobs->links() }}</div>
    @endif
</div>
@endsection
