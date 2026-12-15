@extends('layouts.app')

@section('title', 'System Settings & Master Data')
@section('page-title', 'System & Master Data Management')

@section('content')
<div class="space-y-6">
    <!-- Application Settings -->
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-bold text-slate-900 mb-4">Application &amp; Notification Settings</h2>
        <form method="POST" action="{{ route('admin.system.settings') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Portal Name *</label>
                <input type="text" name="app_name" value="{{ $settings['app_name'] }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Max Active Applications Per Student *</label>
                <input type="number" name="max_active_applications" value="{{ $settings['max_active_applications'] }}" min="1" max="500" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-700">
                <input type="checkbox" name="require_job_moderation" value="1" @checked($settings['require_job_moderation']) class="rounded border-slate-300 text-blue-600">
                <span>Require Placement Officer moderation before newly published jobs appear</span>
            </label>
            <label class="flex items-center gap-2 text-xs text-slate-700">
                <input type="checkbox" name="allow_recruiter_registration" value="1" @checked($settings['allow_recruiter_registration']) class="rounded border-slate-300 text-blue-600">
                <span>Allow public Recruiter self-registration</span>
            </label>
            <label class="flex items-center gap-2 text-xs text-slate-700">
                <input type="checkbox" name="notify_students_on_new_job" value="1" @checked($settings['notify_students_on_new_job']) class="rounded border-slate-300 text-blue-600">
                <span>Send database notifications to students on new job postings</span>
            </label>
            <label class="flex items-center gap-2 text-xs text-slate-700">
                <input type="checkbox" name="email_notifications_enabled" value="1" @checked($settings['email_notifications_enabled']) class="rounded border-slate-300 text-blue-600">
                <span>Enable Email notifications alongside database notifications</span>
            </label>
            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Save Settings</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Departments -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <h3 class="text-base font-bold text-slate-900">Departments</h3>
            <form method="POST" action="{{ route('admin.system.departments.store') }}" class="flex gap-2">
                @csrf
                <input type="text" name="name" required placeholder="Department name" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <input type="text" name="code" placeholder="Code" class="w-24 rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Add</button>
            </form>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($departments as $dept)
                    <div class="py-2 flex items-center justify-between">
                        <span><strong>{{ $dept->name }}</strong> {{ $dept->code ? "({$dept->code})" : '' }}</span>
                        <form method="POST" action="{{ route('admin.system.departments.destroy', $dept) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-600 font-semibold cursor-pointer">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Courses -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <h3 class="text-base font-bold text-slate-900">Courses</h3>
            <form method="POST" action="{{ route('admin.system.courses.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                @csrf
                <select name="department_id" class="rounded-lg border border-slate-300 px-2 py-2 text-xs bg-white">
                    <option value="">Any Dept</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
                <input type="text" name="name" required placeholder="Course name (e.g. B.Tech)" class="sm:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <div class="flex gap-1">
                    <input type="number" name="duration_years" value="4" min="1" max="10" required class="w-14 rounded-lg border border-slate-300 px-2 py-2 text-xs">
                    <button type="submit" class="flex-1 px-3 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Add</button>
                </div>
            </form>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($courses as $course)
                    <div class="py-2 flex items-center justify-between">
                        <span><strong>{{ $course->name }}</strong> ({{ $course->duration_years }} yrs) &mdash; {{ $course->department?->name ?? 'General' }}</span>
                        <form method="POST" action="{{ route('admin.system.courses.destroy', $course) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-600 font-semibold cursor-pointer">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Academic Years -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <h3 class="text-base font-bold text-slate-900">Academic Years</h3>
            <form method="POST" action="{{ route('admin.system.years.store') }}" class="flex flex-wrap gap-2 items-center">
                @csrf
                <input type="text" name="name" required placeholder="e.g. 2026-2027" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <label class="inline-flex items-center gap-1 text-xs">
                    <input type="checkbox" name="is_current" value="1"> Current
                </label>
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Add</button>
            </form>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($academicYears as $year)
                    <div class="py-2 flex items-center justify-between gap-2">
                        <span><strong>{{ $year->name }}</strong> @if($year->is_current) <span class="text-emerald-600 font-bold">(Current)</span> @endif</span>
                        <div class="flex gap-2">
                            @if(!$year->is_current)
                                <form method="POST" action="{{ route('admin.system.years.current', $year) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-blue-600 font-semibold cursor-pointer">Set Current</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.system.years.destroy', $year) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 font-semibold cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Job Categories -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <h3 class="text-base font-bold text-slate-900">Job Categories</h3>
            <form method="POST" action="{{ route('admin.system.categories.store') }}" class="flex gap-2">
                @csrf
                <input type="text" name="name" required placeholder="e.g. Software Engineering" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Add</button>
            </form>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($categories as $cat)
                    <div class="py-2 flex items-center justify-between">
                        <span><strong>{{ $cat->name }}</strong> ({{ $cat->jobs_count }} jobs)</span>
                        <form method="POST" action="{{ route('admin.system.categories.destroy', $cat) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-600 font-semibold cursor-pointer">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
