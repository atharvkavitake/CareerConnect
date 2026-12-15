@extends('layouts.app')

@section('title', 'My Applications')
@section('page-title', 'Application Tracker')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form method="GET" action="{{ route('student.applications.index') }}" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search job title or company..."
                   class="flex-1 min-w-[200px] rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Statuses</option>
                @foreach(\App\Models\Application::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold cursor-pointer">Filter</button>
        </form>
    </div>

    @if($applications->isEmpty())
        <x-empty-state title="No applications found" description="Start applying for verified jobs and internships to track your progress here.">
            <x-slot:action>
                <a href="{{ route('student.jobs.index') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold">Explore Jobs</a>
            </x-slot:action>
        </x-empty-state>
    @else
        <div class="space-y-4">
            @foreach($applications as $application)
                <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <a href="{{ route('student.jobs.show', $application->job) }}" class="text-base font-bold text-slate-900 hover:text-blue-600">
                                {{ $application->job->title }}
                            </a>
                            <x-status-badge :status="$application->status" />
                        </div>
                        <p class="text-xs text-slate-600">
                            {{ $application->job->company->name }} &bull; Applied {{ $application->created_at->format('d M Y') }}
                        </p>
                        @if($application->status_remarks)
                            <p class="text-xs text-slate-500"><strong>Note:</strong> {{ $application->status_remarks }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        @if($application->interviews->isNotEmpty())
                            <a href="{{ route('student.interviews.index') }}" class="px-3.5 py-2 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold">
                                {{ $application->interviews->count() }} Interview(s)
                            </a>
                        @endif
                        @if($application->offer)
                            <a href="{{ route('student.offers.index') }}" class="px-3.5 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">
                                View Offer
                            </a>
                        @endif
                        @if($application->canBeWithdrawn())
                            <form method="POST" action="{{ route('student.applications.withdraw', $application) }}" onsubmit="return confirm('Withdraw this application?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3.5 py-2 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 cursor-pointer">
                                    Withdraw
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $applications->links() }}</div>
    @endif
</div>
@endsection
