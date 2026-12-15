@extends('layouts.app')

@section('title', 'Campus Offers')
@section('page-title', 'Campus Placement Offers')

@section('content')
<div class="space-y-6">
    <div class="cc-card p-4">
        <form method="GET" action="{{ route('placement.offers.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search student or job title..." class="rounded-xl border px-3 py-2 text-sm">
            <select name="company_id" class="rounded-xl border px-3 py-2 text-sm">
                <option value="">All Companies</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" @selected(request('company_id') == $company->id)>{{ $company->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-xl border px-3 py-2 text-sm">
                <option value="">All Statuses</option>
                @foreach(['pending', 'accepted', 'rejected', 'expired', 'withdrawn'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="cc-btn-primary flex-1 py-2 text-xs">Filter</button>
                <a href="{{ route('placement.offers.index') }}" class="cc-btn-secondary px-3 py-2 text-xs">Reset</a>
            </div>
        </form>
    </div>

    @if($offers->isEmpty())
        <x-empty-state title="No offers issued yet" description="Placement offers issued by verified companies will appear here." />
    @else
        <div class="cc-card overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/70 border-b border-slate-200 dark:border-slate-700 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Student</th>
                        <th class="px-5 py-3">Company &amp; Role</th>
                        <th class="px-5 py-3">Package</th>
                        <th class="px-5 py-3">Joining Date</th>
                        <th class="px-5 py-3">Expiry</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @foreach($offers as $offer)
                        <tr>
                            <td class="px-5 py-3.5 font-bold">{{ $offer->studentProfile->user->name }}</td>
                            <td class="px-5 py-3.5 text-xs">
                                <p class="font-semibold">{{ $offer->job_title }}</p>
                                <p class="text-slate-500">{{ $offer->company->name }}</p>
                            </td>
                            <td class="px-5 py-3.5 font-bold text-emerald-700 dark:text-emerald-400">&#8377;{{ number_format((float)$offer->salary_package, 2) }}</td>
                            <td class="px-5 py-3.5 text-xs">{{ $offer->joining_date->format('d M Y') }}</td>
                            <td class="px-5 py-3.5 text-xs">{{ $offer->expiry_date?->format('d M Y') ?? '—' }}</td>
                            <td class="px-5 py-3.5"><x-status-badge :status="$offer->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $offers->links() }}</div>
    @endif
</div>
@endsection
