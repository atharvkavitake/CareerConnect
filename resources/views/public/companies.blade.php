@extends('layouts.public')

@section('title', 'Companies | CareerConnect')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">Verified Hiring Companies</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Explore companies hiring across Kolhapur, Pune, Bengaluru, and Mumbai.</p>
    </div>

    <form method="GET" action="{{ route('public.companies.index') }}" class="cc-card p-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search company name..." class="rounded-xl border px-3.5 py-2 text-sm">
        <select name="city" class="rounded-xl border px-3 py-2 text-sm">
            <option value="">All Cities</option>
            @foreach($cities as $city)
                <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
            @endforeach
        </select>
        <select name="industry" class="rounded-xl border px-3 py-2 text-sm">
            <option value="">All Industries</option>
            @foreach($industries as $ind)
                <option value="{{ $ind }}" @selected(request('industry') === $ind)>{{ $ind }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="cc-btn-primary flex-1 py-2 text-xs">Filter</button>
            <a href="{{ route('public.companies.index') }}" class="cc-btn-secondary px-3 py-2 text-xs">Reset</a>
        </div>
    </form>

    @if($companies->isEmpty())
        <x-empty-state title="No companies match your filter" description="Try another city or industry filter." />
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($companies as $company)
                <div class="cc-card cc-card-hover p-5 flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            @if($company->logo_path)
                                <img src="{{ route('companies.logo', $company) }}" alt="{{ $company->name }}" class="w-12 h-12 rounded-xl border border-slate-200 dark:border-slate-700 shrink-0">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($company->name, 0, 2)) }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <h2 class="text-base font-bold text-slate-900 dark:text-white truncate">{{ $company->name }}</h2>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $company->industry ?? 'Technology' }}</p>
                                <p class="text-xs text-teal-600 dark:text-teal-400 font-semibold mt-0.5">{{ $company->city }}, {{ $company->state }}</p>
                            </div>
                        </div>
                        <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-2">{{ $company->description }}</p>
                    </div>
                    <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between">
                        <span class="text-xs font-bold text-blue-600 dark:text-blue-400">{{ $company->open_jobs_count }} Open Role(s)</span>
                        <a href="{{ route('public.jobs.index', ['company' => $company->name]) }}" class="cc-btn-secondary px-3 py-1.5 text-xs">View Openings</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $companies->links() }}</div>
    @endif
</div>
@endsection
