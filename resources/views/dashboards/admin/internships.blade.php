@extends('layouts.app')

@section('title', 'Internships Overview')
@section('page-title', 'Platform Internships Overview')

@section('content')
<div class="space-y-6">
    <div class="cc-card p-4">
        <form method="GET" action="{{ route('admin.internships.index') }}" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search internship title..." class="flex-1 min-w-[200px] rounded-xl border px-3 py-2 text-sm">
            <select name="status" class="rounded-xl border px-3 py-2 text-sm">
                <option value="">All Statuses</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                <option value="closed" @selected(request('status') === 'closed')>Closed</option>
            </select>
            <button type="submit" class="cc-btn-primary px-4 py-2 text-xs">Filter</button>
        </form>
    </div>

    <div class="cc-card overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 dark:bg-slate-900/70 border-b border-slate-200 dark:border-slate-700 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Internship Title</th>
                    <th class="px-5 py-3">Company</th>
                    <th class="px-5 py-3">Duration / Stipend</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Applicants</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($jobs as $job)
                    <tr>
                        <td class="px-5 py-3.5 font-bold">{{ $job->title }}</td>
                        <td class="px-5 py-3.5 text-slate-600 dark:text-slate-300">{{ $job->company->name }}</td>
                        <td class="px-5 py-3.5 text-xs">{{ $job->duration ?? 'Flexible' }} &bull; {{ $job->stipend ? '₹' . number_format((float)$job->stipend) . '/mo' : 'Negotiable' }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$job->status" /></td>
                        <td class="px-5 py-3.5 font-semibold">{{ $job->applications_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-6 text-center text-slate-500">No internships found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $jobs->links() }}</div>
</div>
@endsection
