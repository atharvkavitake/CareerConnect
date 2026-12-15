@extends('layouts.app')

@section('title', 'Create Placement Drive')
@section('page-title', 'Schedule Placement Drive')

@section('content')
<form method="POST" action="{{ route('placement.drives.store') }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-1">Drive Title *</label>
            <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Annual Tech Mega Placement Drive 2026"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Drive Date *</label>
            <input type="date" name="drive_date" value="{{ old('drive_date') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">End Date</label>
            <input type="date" name="end_date" value="{{ old('end_date') }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Mode *</label>
            <select name="mode" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                <option value="onsite">On-site / Campus</option>
                <option value="online">Online</option>
                <option value="hybrid">Hybrid</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Venue</label>
            <input type="text" name="venue" value="{{ old('venue') }}" placeholder="e.g. Main Auditorium" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Registration Deadline</label>
            <input type="date" name="registration_deadline" value="{{ old('registration_deadline') }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Status *</label>
            <select name="status" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                <option value="upcoming">Upcoming</option>
                <option value="ongoing">Ongoing</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Minimum CGPA</label>
            <input type="number" step="0.01" min="0" max="10" name="min_cgpa" value="{{ old('min_cgpa') }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Max Active Backlogs</label>
            <input type="number" min="0" max="50" name="max_backlogs" value="{{ old('max_backlogs') }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-1">Eligible Graduation Years (comma-separated)</label>
            <input type="text" name="eligible_graduation_years" value="{{ old('eligible_graduation_years') }}" placeholder="e.g. 2026, 2027"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description') }}</textarea>
        </div>
    </div>

    @if($companies->isNotEmpty())
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Participating Approved Companies</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                @foreach($companies as $company)
                    <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 text-xs">
                        <input type="checkbox" name="company_ids[]" value="{{ $company->id }}" class="rounded border-slate-300 text-blue-600">
                        <span class="font-medium text-slate-800">{{ $company->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    @endif

    @if($departments->isNotEmpty())
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Eligible Departments (leave unchecked for all)</label>
            <div class="flex flex-wrap gap-3">
                @foreach($departments as $dept)
                    <label class="inline-flex items-center gap-1.5 text-xs">
                        <input type="checkbox" name="eligible_departments[]" value="{{ $dept->name }}" class="rounded border-slate-300 text-blue-600">
                        <span>{{ $dept->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    @endif

    <div class="flex justify-end gap-3 pt-2">
        <a href="{{ route('placement.drives.index') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-semibold text-slate-700">Cancel</a>
        <button type="submit" class="px-6 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">Create Placement Drive</button>
    </div>
</form>
@endsection
