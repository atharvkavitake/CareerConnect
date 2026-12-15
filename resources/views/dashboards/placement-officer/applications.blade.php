@extends('layouts.app')

@section('title', 'Application Monitoring')
@section('page-title', 'Campus Application Monitoring')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form method="GET" action="{{ route('placement.applications.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Student or job title..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="company_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Companies</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" @selected(request('company_id') == $company->id)>{{ $company->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Statuses</option>
                @foreach(\App\Models\Application::STATUSES as $k => $lbl)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <input type="text" name="department" value="{{ request('department') }}" placeholder="Department"
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Filter</button>
        </form>
    </div>

    @if($applications->isEmpty())
        <x-empty-state title="No applications found" description="Student job applications across all companies will appear here." />
    @else
        <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Student</th>
                        <th class="px-5 py-3">Department</th>
                        <th class="px-5 py-3">Company &amp; Role</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Interviews / Offer</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($applications as $app)
                        <tr>
                            <td class="px-5 py-4">
                                <a href="{{ route('placement.students.show', $app->studentProfile) }}" class="font-bold text-slate-900 hover:text-blue-600">
                                    {{ $app->studentProfile->user->name }}
                                </a>
                                <p class="text-xs text-slate-500">{{ $app->studentProfile->user->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-600">{{ $app->studentProfile->department ?? 'N/A' }}</td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $app->job->title }}</p>
                                <p class="text-xs text-slate-500">{{ $app->job->company->name }}</p>
                            </td>
                            <td class="px-5 py-4"><x-status-badge :status="$app->status" /></td>
                            <td class="px-5 py-4 text-xs text-slate-600">
                                {{ $app->interviews->count() }} interview(s)
                                @if($app->offer)
                                    &bull; Offer: <strong>{{ ucfirst($app->offer->status) }}</strong>
                                @endif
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
