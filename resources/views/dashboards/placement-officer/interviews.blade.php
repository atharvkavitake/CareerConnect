@extends('layouts.app')

@section('title', 'Campus Interviews')
@section('page-title', 'Campus Interview Monitoring')

@section('content')
<div class="space-y-6">
    <div class="cc-card p-4">
        <form method="GET" action="{{ route('placement.interviews.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search student or company..." class="rounded-xl border px-3 py-2 text-sm">
            <select name="status" class="rounded-xl border px-3 py-2 text-sm">
                <option value="">All Statuses</option>
                @foreach(['scheduled', 'rescheduled', 'completed', 'cancelled'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <select name="result" class="rounded-xl border px-3 py-2 text-sm">
                <option value="">All Results</option>
                @foreach(['pending', 'passed', 'failed', 'on_hold'] as $res)
                    <option value="{{ $res }}" @selected(request('result') === $res)>{{ ucwords(str_replace('_', ' ', $res)) }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="cc-btn-primary flex-1 py-2 text-xs">Filter</button>
                <a href="{{ route('placement.interviews.index') }}" class="cc-btn-secondary px-3 py-2 text-xs">Reset</a>
            </div>
        </form>
    </div>

    @if($interviews->isEmpty())
        <x-empty-state title="No interviews scheduled" description="Scheduled candidate interviews across all companies will appear here." />
    @else
        <div class="cc-card overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/70 border-b border-slate-200 dark:border-slate-700 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Student</th>
                        <th class="px-5 py-3">Company &amp; Role</th>
                        <th class="px-5 py-3">Round &amp; Mode</th>
                        <th class="px-5 py-3">Scheduled At</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Result</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @foreach($interviews as $interview)
                        <tr>
                            <td class="px-5 py-3.5 font-bold">{{ $interview->application->studentProfile->user->name }}</td>
                            <td class="px-5 py-3.5 text-xs">
                                <p class="font-semibold">{{ $interview->application->job->title }}</p>
                                <p class="text-slate-500">{{ $interview->application->job->company->name }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs">{{ $interview->round_name }} &bull; {{ ucwords(str_replace('_', ' ', $interview->interview_type)) }}</td>
                            <td class="px-5 py-3.5 text-xs">{{ $interview->scheduled_at->format('d M Y, h:i A') }}</td>
                            <td class="px-5 py-3.5"><x-status-badge :status="$interview->status" /></td>
                            <td class="px-5 py-3.5"><x-status-badge :status="$interview->result" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $interviews->links() }}</div>
    @endif
</div>
@endsection
