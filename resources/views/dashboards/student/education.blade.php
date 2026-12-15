@extends('layouts.app')

@section('title', 'Academic Records')
@section('page-title', 'Academic & Education Records')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-bold text-slate-900 mb-4">Add Education Record</h2>
        <form method="POST" action="{{ route('student.education.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Institution / University Name *</label>
                <input type="text" name="institution_name" value="{{ old('institution_name') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Degree / Qualification *</label>
                <input type="text" name="degree" value="{{ old('degree') }}" placeholder="e.g. B.Tech / HSC / SSC" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Department / Stream</label>
                <input type="text" name="department" value="{{ old('department') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Passing Year *</label>
                <input type="number" name="passing_year" min="2005" max="2040" value="{{ old('passing_year', date('Y')) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Score Type *</label>
                    <select name="score_type" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm bg-white">
                        <option value="CGPA">CGPA</option>
                        <option value="Percentage">Percentage</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Score Value *</label>
                    <input type="number" name="score_value" step="0.01" min="0" max="100" value="{{ old('score_value') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 outline-none">
                </div>
            </div>
            <div class="md:col-span-3 flex items-center justify-between pt-2">
                <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="is_current" value="1" class="rounded border-slate-300 text-blue-600">
                    <span>Currently pursuing</span>
                </label>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">
                    + Add Record
                </button>
            </div>
        </form>
    </div>

    @if($records->isEmpty())
        <x-empty-state title="No academic records added" description="Add your 10th, 12th, diploma, or university degree details above." />
    @else
        <div class="space-y-4">
            @foreach($records as $record)
                <div class="bg-white rounded-xl border border-slate-200 p-5">
                    <form method="POST" action="{{ route('student.education.update', $record) }}" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
                        @csrf
                        @method('PUT')
                        <div class="md:col-span-2">
                            <label class="block text-[11px] font-semibold text-slate-500 mb-1">Institution</label>
                            <input type="text" name="institution_name" value="{{ $record->institution_name }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 mb-1">Degree</label>
                            <input type="text" name="degree" value="{{ $record->degree }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 mb-1">Department</label>
                            <input type="text" name="department" value="{{ $record->department }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 mb-1">Year &amp; Score</label>
                            <div class="flex gap-1.5">
                                <input type="number" name="passing_year" value="{{ $record->passing_year }}" required class="w-20 rounded-lg border border-slate-300 px-2 py-2 text-sm">
                                <select name="score_type" class="w-24 rounded-lg border border-slate-300 px-1.5 py-2 text-xs bg-white">
                                    <option value="CGPA" @selected($record->score_type === 'CGPA')>CGPA</option>
                                    <option value="Percentage" @selected($record->score_type === 'Percentage')>%</option>
                                </select>
                                <input type="number" step="0.01" name="score_value" value="{{ $record->score_value }}" required class="w-20 rounded-lg border border-slate-300 px-2 py-2 text-sm">
                            </div>
                        </div>
                        <div class="flex items-center gap-2 justify-end">
                            <button type="submit" class="px-3.5 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 cursor-pointer">Update</button>
                    </form>
                            <form method="POST" action="{{ route('student.education.destroy', $record) }}" onsubmit="return confirm('Delete this academic record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3.5 py-2 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold hover:bg-rose-100 cursor-pointer">Delete</button>
                            </form>
                        </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
