@extends('layouts.app')

@section('title', 'Applicants')
@section('page-title', 'Applicant Management')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form method="GET" action="{{ route('recruiter.applications.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search student name, email, roll no..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="job_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Jobs</option>
                @foreach($jobs as $j)
                    <option value="{{ $j->id }}" @selected(request('job_id') == $j->id)>{{ $j->title }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Statuses</option>
                @foreach(\App\Models\Application::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="text" name="department" value="{{ request('department') }}" placeholder="Department"
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Filter</button>
                <a href="{{ route('recruiter.applications.index') }}" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 flex items-center">Reset</a>
            </div>
        </form>
    </div>

    @if($applications->isEmpty())
        <x-empty-state title="No applicants found" description="No candidates match the selected filters yet." />
    @else
        <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Candidate</th>
                        <th class="px-5 py-3">Job Role</th>
                        <th class="px-5 py-3">Department / CGPA</th>
                        <th class="px-5 py-3">Applied On</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($applications as $app)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $app->studentProfile->user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $app->studentProfile->user->email }}</p>
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-800">{{ $app->job->title }}</td>
                            <td class="px-5 py-4 text-xs text-slate-600">
                                {{ $app->studentProfile->department ?? 'N/A' }}
                                <br>CGPA: <strong>{{ $app->studentProfile->cgpa ?? 'N/A' }}</strong>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500">{{ $app->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-4"><x-status-badge :status="$app->status" /></td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    @if($app->resume_snapshot_path || $app->studentProfile?->resume)
                                        <a href="{{ route('recruiter.applications.resume.download', $app) }}" class="cc-btn-secondary px-2.5 py-1.5 text-xs">Resume</a>
                                    @endif
                                    @if(!in_array($app->status, ['shortlisted', 'selected', 'offered']))
                                        <form method="POST" action="{{ route('recruiter.applications.status', $app) }}" class="inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="shortlisted">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">Shortlist</button>
                                        </form>
                                    @endif
                                    @if(!in_array($app->status, ['rejected', 'withdrawn', 'offered']))
                                        <form method="POST" action="{{ route('recruiter.applications.status', $app) }}" class="inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">Reject</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('recruiter.applications.show', $app) }}" class="cc-btn-primary px-3 py-1.5 text-xs">
                                        Review / Schedule
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $applications->links() }}</div>
    @endif
</div>
@endsection
