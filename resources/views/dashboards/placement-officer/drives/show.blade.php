@extends('layouts.app')

@section('title', $drive->title)
@section('page-title', 'Placement Drive Details')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-3">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $drive->title }}</h2>
                    <x-status-badge :status="$drive->status" />
                </div>
                <p class="text-xs text-slate-500 mt-1">Date: {{ $drive->drive_date->format('d M Y') }} &bull; Mode: {{ ucfirst($drive->mode) }} &bull; Venue: {{ $drive->venue ?? 'N/A' }}</p>
            </div>
            <a href="{{ route('placement.drives.edit', $drive) }}" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700">Edit Drive</a>
        </div>
        @if($drive->description)
            <p class="text-sm text-slate-600">{{ $drive->description }}</p>
        @endif
        <div class="flex flex-wrap gap-2">
            @foreach($drive->companies as $c)
                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-800 text-xs font-semibold">{{ $c->name }}</span>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        <h3 class="text-base font-bold text-slate-900">Registered Students ({{ $drive->registrations->count() }})</h3>
        @if($drive->registrations->isEmpty())
            <p class="text-sm text-slate-500">No students have registered for this drive yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="py-2.5 pr-4">Student</th>
                            <th class="py-2.5 pr-4">Department</th>
                            <th class="py-2.5 pr-4">CGPA</th>
                            <th class="py-2.5 pr-4">Status</th>
                            <th class="py-2.5 text-right">Update</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($drive->registrations as $reg)
                            <tr>
                                <td class="py-3 pr-4">
                                    <p class="font-bold text-slate-900">{{ $reg->studentProfile->user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $reg->studentProfile->user->email }}</p>
                                </td>
                                <td class="py-3 pr-4 text-xs">{{ $reg->studentProfile->department ?? 'N/A' }}</td>
                                <td class="py-3 pr-4 text-xs font-semibold">{{ $reg->studentProfile->cgpa ?? 'N/A' }}</td>
                                <td class="py-3 pr-4"><x-status-badge :status="$reg->status" /></td>
                                <td class="py-3 text-right">
                                    <form method="POST" action="{{ route('placement.drives.registrations.update', $reg) }}" class="inline-flex gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs bg-white">
                                            @foreach(['registered', 'attended', 'shortlisted', 'selected', 'cancelled'] as $st)
                                                <option value="{{ $st }}" @selected($reg->status === $st)>{{ ucfirst($st) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
