@extends('layouts.app')

@section('title', 'Placement Drives')
@section('page-title', 'Campus Placement Drives')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-slate-600">Organize campus placement drives, participating companies, and eligibility criteria.</p>
        <a href="{{ route('placement.drives.create') }}" class="px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
            + Create Placement Drive
        </a>
    </div>

    @if($drives->isEmpty())
        <x-empty-state title="No placement drives created" description="Schedule your first campus placement drive and invite participating companies." />
    @else
        <div class="space-y-4">
            @foreach($drives as $drive)
                <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <a href="{{ route('placement.drives.show', $drive) }}" class="text-lg font-bold text-slate-900 hover:text-blue-600">{{ $drive->title }}</a>
                            <x-status-badge :status="$drive->status" />
                        </div>
                        <p class="text-xs text-slate-500">
                            Date: {{ $drive->drive_date->format('d M Y') }}
                            &bull; Mode: {{ ucfirst($drive->mode) }}
                            &bull; Companies: {{ $drive->companies->pluck('name')->join(', ') ?: 'None selected' }}
                            &bull; <strong>{{ $drive->registrations_count }} Registered</strong>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('placement.drives.show', $drive) }}" class="px-3.5 py-2 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold">
                            Registrations ({{ $drive->registrations_count }})
                        </a>
                        <a href="{{ route('placement.drives.edit', $drive) }}" class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('placement.drives.destroy', $drive) }}" onsubmit="return confirm('Delete this placement drive?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3.5 py-2 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold cursor-pointer">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $drives->links() }}</div>
    @endif
</div>
@endsection
