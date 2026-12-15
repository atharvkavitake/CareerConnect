@extends('layouts.app')

@section('title', 'Placement Drives')
@section('page-title', 'Campus Placement Drives')

@section('content')
<div class="space-y-4">
    @if($drives->isEmpty())
        <x-empty-state title="No placement drives scheduled" description="Upcoming campus placement drives announced by the Placement Office will appear here." />
    @else
        @foreach($drives as $drive)
            @php
                $eligibility = $drive->isEligibleFor($profile);
                $regStatus = $registeredDriveIds[$drive->id] ?? null;
            @endphp
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <a href="{{ route('student.drives.show', $drive) }}" class="text-lg font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">{{ $drive->title }}</a>
                            <x-status-badge :status="$drive->status" />
                            @if($regStatus)
                                <x-status-badge :status="$regStatus" />
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            Drive Date: {{ $drive->drive_date->format('d M Y') }}
                            @if($drive->end_date) - {{ $drive->end_date->format('d M Y') }} @endif
                            &bull; Mode: {{ ucfirst($drive->mode) }}
                            @if($drive->venue) &bull; Venue: {{ $drive->venue }} @endif
                        </p>
                    </div>

                    @if($regStatus)
                        <span class="px-3.5 py-2 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                            Registered ({{ ucfirst($regStatus) }})
                        </span>
                    @elseif($eligibility['eligible'] && in_array($drive->status, ['upcoming', 'ongoing']))
                        <form method="POST" action="{{ route('student.drives.register', $drive) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
                                Register for Drive
                            </button>
                        </form>
                    @endif
                </div>

                @if($drive->description)
                    <p class="text-sm text-slate-600">{{ $drive->description }}</p>
                @endif

                <div class="flex flex-wrap gap-2 text-xs">
                    @foreach($drive->companies as $company)
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-medium">{{ $company->name }}</span>
                    @endforeach
                </div>

                @if(!$eligibility['eligible'] && !$regStatus)
                    <p class="text-xs text-rose-600">Not Eligible: {{ implode(' ', $eligibility['reasons']) }}</p>
                @endif
            </div>
        @endforeach
        <div>{{ $drives->links() }}</div>
    @endif
</div>
@endsection
