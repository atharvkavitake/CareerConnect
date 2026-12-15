@extends('layouts.app')

@section('title', 'Jobs Overview')
@section('page-title', 'Platform Jobs Overview')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Job Title</th>
                    <th class="px-5 py-3">Company</th>
                    <th class="px-5 py-3">Type</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Applicants</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($jobs as $job)
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-slate-900">{{ $job->title }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $job->company->name }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$job->employment_type" /></td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$job->status" /></td>
                        <td class="px-5 py-3.5 font-semibold">{{ $job->applications_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $jobs->links() }}</div>
</div>
@endsection
