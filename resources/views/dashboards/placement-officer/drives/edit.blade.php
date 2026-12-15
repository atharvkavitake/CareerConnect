@extends('layouts.app')

@section('title', 'Edit Placement Drive')
@section('page-title', 'Edit Placement Drive')

@section('content')
@php
    $selectedCompanies = old('company_ids', $drive->companies->pluck('id')->toArray());
    $selectedDepts = old('eligible_departments', $drive->eligible_departments ?? []);
    $yearsString = old('eligible_graduation_years', $drive->eligible_graduation_years ? implode(', ', $drive->eligible_graduation_years) : '');
@endphp
<form method="POST" action="{{ route('placement.drives.update', $drive) }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-1">Drive Title *</label>
            <input type="text" name="title" value="{{ old('title', $drive->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Drive Date *</label>
            <input type="date" name="drive_date" value="{{ old('drive_date', $drive->drive_date->format('Y-m-d')) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">End Date</label>
            <input type="date" name="end_date" value="{{ old('end_date', $drive->end_date?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Mode *</label>
            <select name="mode" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                @foreach(['onsite' => 'On-site / Campus', 'online' => 'Online', 'hybrid' => 'Hybrid'] as $val => $lbl)
                    <option value="{{ $val }}" @selected(old('mode', $drive->mode) === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Venue</label>
            <input type="text" name="venue" value="{{ old('venue', $drive->venue) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Registration Deadline</label>
            <input type="date" name="registration_deadline" value="{{ old('registration_deadline', $drive->registration_deadline?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Status *</label>
            <select name="status" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                @foreach(['upcoming', 'ongoing', 'completed', 'cancelled'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $drive->status) === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Minimum CGPA</label>
            <input type="number" step="0.01" min="0" max="10" name="min_cgpa" value="{{ old('min_cgpa', $drive->min_cgpa) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Max Active Backlogs</label>
            <input type="number" min="0" max="50" name="max_backlogs" value="{{ old('max_backlogs', $drive->max_backlogs) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-1">Eligible Graduation Years</label>
            <input type="text" name="eligible_graduation_years" value="{{ $yearsString }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description', $drive->description) }}</textarea>
        </div>
    </div>

    @if($companies->isNotEmpty())
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Participating Companies</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                @foreach($companies as $company)
                    <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 text-xs">
                        <input type="checkbox" name="company_ids[]" value="{{ $company->id }}" @checked(in_array($company->id, $selectedCompanies)) class="rounded border-slate-300 text-blue-600">
                        <span class="font-medium text-slate-800">{{ $company->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    @endif

    @if($departments->isNotEmpty())
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Eligible Departments</label>
            <div class="flex flex-wrap gap-3">
                @foreach($departments as $dept)
                    <label class="inline-flex items-center gap-1.5 text-xs">
                        <input type="checkbox" name="eligible_departments[]" value="{{ $dept->name }}" @checked(in_array($dept->name, $selectedDepts, true)) class="rounded border-slate-300 text-blue-600">
                        <span>{{ $dept->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    @endif

    <div class="flex justify-end gap-3 pt-2">
        <a href="{{ route('placement.drives.index') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-semibold text-slate-700">Cancel</a>
        <button type="submit" class="px-6 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">Save Drive</button>
    </div>
</form>
@endsection
