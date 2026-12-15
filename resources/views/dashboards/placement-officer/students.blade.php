@extends('layouts.app')

@section('title', 'Manage Students')
@section('page-title', 'Student Management & Eligibility')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form method="GET" action="{{ route('placement.students.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, enrollment..."
                   class="lg:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input type="text" name="department" value="{{ request('department') }}" placeholder="Department"
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input type="number" name="graduation_year" value="{{ request('graduation_year') }}" placeholder="Grad Year"
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="placement_status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Placement Status</option>
                <option value="unplaced" @selected(request('placement_status') === 'unplaced')>Unplaced</option>
                <option value="placed" @selected(request('placement_status') === 'placed')>Placed</option>
                <option value="opted_out" @selected(request('placement_status') === 'opted_out')>Opted Out</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Filter</button>
                <a href="{{ route('placement.students.index') }}" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 flex items-center">Reset</a>
            </div>
        </form>
    </div>

    @if($students->isEmpty())
        <x-empty-state title="No students found" description="No registered students match the current search filters." />
    @else
        <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Student</th>
                        <th class="px-5 py-3">Department / Course</th>
                        <th class="px-5 py-3">Grad Year / CGPA</th>
                        <th class="px-5 py-3">Eligibility</th>
                        <th class="px-5 py-3">Placement</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($students as $student)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $student->user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $student->user->email }} &bull; {{ $student->enrollment_number ?? 'No ID' }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-700">
                                {{ $student->department ?? 'N/A' }}<br>
                                <span class="text-slate-500">{{ $student->course ?? 'N/A' }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-700">
                                {{ $student->graduation_year ?? 'N/A' }} &bull; CGPA: <strong>{{ $student->cgpa ?? 'N/A' }}</strong>
                                <br>Backlogs: {{ $student->active_backlogs }}
                            </td>
                            <td class="px-5 py-4">
                                <x-status-badge :status="$student->is_placement_eligible ? 'eligible' : 'ineligible'" />
                            </td>
                            <td class="px-5 py-4">
                                <x-status-badge :status="$student->placement_status" />
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                @if($student->resume)
                                    <a href="{{ route('placement.students.resume', $student) }}" class="text-xs font-semibold text-emerald-700 hover:underline">Resume</a>
                                @endif
                                <a href="{{ route('placement.students.show', $student) }}" class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold">Manage</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $students->links() }}</div>
    @endif
</div>
@endsection
