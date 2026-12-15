@extends('layouts.public')

@section('title', 'CareerConnect | Discover Opportunities. Build Your Career. Get Placed.')

@section('content')
<!-- 1. Hero Section -->
<section class="relative overflow-hidden border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 dark:bg-blue-500/15 border border-blue-200 dark:border-blue-500/30 px-3.5 py-1.5 text-xs font-bold text-blue-700 dark:text-blue-300">
                    <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                    SMART CAMPUS PLACEMENT &amp; INTERNSHIP PLATFORM
                </span>

                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white leading-[1.12]">
                    Discover Opportunities. Build Your Career. <span class="text-blue-600 dark:text-blue-400">Get Placed.</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                    CareerConnect unites students, verified recruiters, and campus placement officers in one streamlined portal to discover jobs, apply for internships, schedule interviews, and manage campus drives.
                </p>

                <!-- Search Bar -->
                <form method="GET" action="{{ route('public.jobs.index') }}" class="cc-card p-2.5 flex flex-col sm:flex-row gap-2">
                    <input type="text" name="search" placeholder="Job title, skill, or company..."
                           class="flex-1 rounded-xl border px-3.5 py-2.5 text-sm">
                    <input type="text" name="location" placeholder="City (Pune, Kolhapur, Bengaluru, Mumbai)"
                           class="sm:w-56 rounded-xl border px-3.5 py-2.5 text-sm">
                    <button type="submit" class="cc-btn-primary px-5 py-2.5 text-sm shrink-0">
                        Search Jobs
                    </button>
                </form>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('public.internships.index') }}" class="cc-btn-teal px-5 py-2.5 text-sm">
                        Explore Internships &rarr;
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="cc-btn-secondary px-5 py-2.5 text-sm">
                            Student Sign Up
                        </a>
                    @endguest
                </div>
            </div>

            <!-- Hero Visual Summary Card -->
            <div class="lg:col-span-5">
                <div class="cc-card p-6 space-y-5 shadow-xl">
                    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Live Campus Snapshot</span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 dark:text-emerald-400">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Active Portal
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700">
                            <p class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">{{ $stats['companies'] }}+</p>
                            <p class="text-xs font-semibold text-slate-600 dark:text-slate-300 mt-0.5">Verified Companies</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700">
                            <p class="text-2xl font-extrabold text-teal-600 dark:text-teal-400">{{ $stats['jobs'] }}+</p>
                            <p class="text-xs font-semibold text-slate-600 dark:text-slate-300 mt-0.5">Full-Time Roles</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700">
                            <p class="text-2xl font-extrabold text-indigo-600 dark:text-indigo-400">{{ $stats['internships'] }}+</p>
                            <p class="text-xs font-semibold text-slate-600 dark:text-slate-300 mt-0.5">Open Internships</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700">
                            <p class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $stats['students'] }}+</p>
                            <p class="text-xs font-semibold text-slate-600 dark:text-slate-300 mt-0.5">Registered Students</p>
                        </div>
                    </div>

                    <div class="rounded-xl bg-blue-50 dark:bg-blue-500/15 border border-blue-200/70 dark:border-blue-500/30 p-3.5 text-xs text-blue-900 dark:text-blue-200 flex items-center justify-between">
                        <span>Hiring across Kolhapur, Pune, Bengaluru &amp; Mumbai</span>
                        <span class="font-bold">{{ $stats['placements'] }} Placed</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Featured Companies -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-7">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Hiring Partners</p>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">Featured Companies</h2>
        </div>
        <a href="{{ route('public.companies.index') }}" class="text-sm font-semibold text-blue-600 dark:text-blue-400 hover:underline">View All Companies &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($featuredCompanies as $company)
            <a href="{{ route('public.jobs.index', ['company' => $company->name]) }}" class="cc-card cc-card-hover p-5 flex items-start gap-3.5">
                @if($company->logo_path)
                    <img src="{{ route('companies.logo', $company) }}" alt="{{ $company->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 dark:border-slate-700 shrink-0">
                @else
                    <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($company->name, 0, 2)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $company->name }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">{{ $company->industry ?? 'Technology' }}</p>
                    <p class="text-xs font-semibold text-teal-600 dark:text-teal-400 mt-1.5">{{ $company->city }} &bull; {{ $company->open_jobs_count }} open role(s)</p>
                </div>
            </a>
        @endforeach
    </div>
</section>

<!-- 3. Latest Jobs -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-7">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Full-Time Openings</p>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">Latest Campus Jobs</h2>
        </div>
        <a href="{{ route('public.jobs.index') }}" class="text-sm font-semibold text-blue-600 dark:text-blue-400 hover:underline">Browse All Jobs &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($latestJobs as $job)
            <div class="cc-card cc-card-hover p-5 flex flex-col justify-between gap-4">
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($job->company->logo_path)
                                <img src="{{ route('companies.logo', $job->company) }}" alt="{{ $job->company->name }}" class="w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($job->company->name, 0, 2)) }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <h3 class="text-base font-bold text-slate-900 dark:text-white truncate">{{ $job->title }}</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $job->company->name }}</p>
                            </div>
                        </div>
                        <x-status-badge :status="$job->employment_type" />
                    </div>

                    <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600 dark:text-slate-300">
                        <span>{{ $job->location ?? 'India' }}</span>
                        @if($job->salary_min || $job->salary_max)
                            <span class="font-semibold text-emerald-700 dark:text-emerald-400">&#8377;{{ number_format((float)$job->salary_min) }} - &#8377;{{ number_format((float)$job->salary_max) }}</span>
                        @endif
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between gap-2">
                    <span class="text-[11px] text-slate-500 dark:text-slate-400">
                        Deadline: {{ $job->application_deadline?->format('d M Y') ?? 'Open' }}
                    </span>
                    <a href="{{ route('public.jobs.show', $job) }}" class="cc-btn-primary px-3.5 py-1.5 text-xs">View Details</a>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- 4. Latest Internships -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-7">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-teal-600 dark:text-teal-400">Early Career</p>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">Latest Internships</h2>
        </div>
        <a href="{{ route('public.internships.index') }}" class="text-sm font-semibold text-blue-600 dark:text-blue-400 hover:underline">Explore Internships &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($latestInternships as $intern)
            <div class="cc-card cc-card-hover p-5 flex flex-col justify-between gap-4">
                <div class="space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ $intern->title }}</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $intern->company->name }} &bull; {{ $intern->location }}</p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-teal-50 dark:bg-teal-500/15 text-teal-700 dark:text-teal-300 text-xs font-semibold">
                            {{ $intern->duration ?? 'Internship' }}
                        </span>
                    </div>
                    <p class="text-xs font-semibold text-emerald-700 dark:text-emerald-400">
                        Stipend: {{ $intern->stipend ? '₹' . number_format((float)$intern->stipend) . '/month' : 'Competitive' }}
                        &bull; {{ ucfirst($intern->work_mode ?? 'onsite') }}
                    </p>
                </div>

                <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between">
                    <span class="text-[11px] text-slate-500 dark:text-slate-400">Openings: {{ $intern->openings }}</span>
                    <a href="{{ route('public.jobs.show', $intern) }}" class="cc-btn-secondary px-3.5 py-1.5 text-xs">View &amp; Apply</a>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- 5. How CareerConnect Works -->
<section id="about" class="border-y border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Workflow</p>
            <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white mt-1">How CareerConnect Works</h2>
            <p class="text-sm text-slate-600 dark:text-slate-300 mt-2">Purpose-built portals for every stakeholder in campus recruitment.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="cc-card p-6 space-y-2.5">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 font-extrabold flex items-center justify-center">01</div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Students Build &amp; Apply</h3>
                <p class="text-sm text-slate-600 dark:text-slate-300">Complete academic profiles, showcase skills, upload private PDF resumes, check eligibility automatically, and apply in one click.</p>
            </div>
            <div class="cc-card p-6 space-y-2.5">
                <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-500/15 text-teal-600 dark:text-teal-400 font-extrabold flex items-center justify-center">02</div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Recruiters Hire Faster</h3>
                <p class="text-sm text-slate-600 dark:text-slate-300">Publish jobs and internships with CGPA/department filters, review candidate resumes, schedule interviews, and issue digital offers.</p>
            </div>
            <div class="cc-card p-6 space-y-2.5">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-500/15 text-indigo-600 dark:text-indigo-400 font-extrabold flex items-center justify-center">03</div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Placement Cell Orchestrates</h3>
                <p class="text-sm text-slate-600 dark:text-slate-300">Verify companies, manage student eligibility, organize multi-company placement drives, and export department &amp; package analytics.</p>
            </div>
        </div>
    </div>
</section>

<!-- 6. Platform Statistics & 7. Popular Job Categories -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-12">
    <div class="rounded-2xl bg-[#172554] dark:bg-slate-900 border border-blue-900/40 dark:border-slate-800 p-8 text-white grid grid-cols-2 lg:grid-cols-5 gap-6 text-center">
        <div>
            <p class="text-3xl font-extrabold text-teal-300">{{ $stats['companies'] }}</p>
            <p class="text-xs text-blue-200 mt-1">Verified Companies</p>
        </div>
        <div>
            <p class="text-3xl font-extrabold">{{ $stats['jobs'] }}</p>
            <p class="text-xs text-blue-200 mt-1">Active Job Roles</p>
        </div>
        <div>
            <p class="text-3xl font-extrabold text-teal-300">{{ $stats['internships'] }}</p>
            <p class="text-xs text-blue-200 mt-1">Active Internships</p>
        </div>
        <div>
            <p class="text-3xl font-extrabold">{{ $stats['students'] }}</p>
            <p class="text-xs text-blue-200 mt-1">Students Enrolled</p>
        </div>
        <div class="col-span-2 lg:col-span-1">
            <p class="text-3xl font-extrabold text-emerald-300">{{ $stats['placements'] }}</p>
            <p class="text-xs text-blue-200 mt-1">Offers Accepted</p>
        </div>
    </div>

    <div>
        <div class="flex items-end justify-between mb-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Browse By Domain</p>
                <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">Popular Job Categories</h2>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('public.jobs.index', ['category' => $category->id]) }}" class="cc-card cc-card-hover p-5 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">{{ $category->name }}</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $category->active_jobs_count }} open positions</p>
                    </div>
                    <span class="text-blue-600 dark:text-blue-400 text-sm font-bold">&rarr;</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 8. Student Testimonials -->
<section class="border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-10">
            <p class="text-xs font-bold uppercase tracking-wider text-teal-600 dark:text-teal-400">Campus Voices</p>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">Trusted by Students &amp; Recruiters</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="cc-card p-6 space-y-3">
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">"Automatic eligibility checks saved hours during placement season. I tracked my interviews and accepted my offer right from the portal."</p>
                <p class="text-xs font-bold text-slate-900 dark:text-white">Aarav Sharma &mdash; B.Tech Computer Engineering, Pune</p>
            </div>
            <div class="cc-card p-6 space-y-3">
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">"Finding verified summer internships in Bengaluru and Kolhapur was effortless with stipend and work-mode filters."</p>
                <p class="text-xs font-bold text-slate-900 dark:text-white">Meera Joshi &mdash; B.Tech AI &amp; Data Science, Mumbai</p>
            </div>
            <div class="cc-card p-6 space-y-3">
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">"As a Placement Officer, coordinating 20+ drives and exporting department-wise reports takes seconds instead of spreadsheets."</p>
                <p class="text-xs font-bold text-slate-900 dark:text-white">Dr. Priya Deshmukh &mdash; Campus Placement Office</p>
            </div>
        </div>
    </div>
</section>

<!-- 9. Call to Action -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 p-8 sm:p-10 text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-lg">
        <div class="space-y-2 max-w-xl">
            <h2 class="text-2xl sm:text-3xl font-extrabold">Ready to Launch Your Campus Career?</h2>
            <p class="text-sm text-blue-100">Create your student profile or register your company to participate in upcoming campus drives.</p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-white text-blue-700 font-bold text-sm hover:bg-blue-50 transition">
                Student Registration
            </a>
            <a href="{{ route('register.recruiter') }}" class="px-5 py-2.5 rounded-xl bg-teal-400 text-slate-950 font-bold text-sm hover:bg-teal-300 transition">
                Recruiter Registration
            </a>
        </div>
    </div>
</section>
@endsection
