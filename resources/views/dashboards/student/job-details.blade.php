@extends('layouts.app')

@section('title', $job->title)
@section('page-title', 'Opportunity Details')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left: Job Details -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-2xl font-extrabold text-slate-900">{{ $job->title }}</h2>
                        <x-status-badge :status="$job->employment_type" />
                    </div>
                    <p class="text-sm font-semibold text-blue-600 mt-1">{{ $job->company->name }}</p>
                </div>

                <form method="POST" action="{{ route('student.jobs.save', $job) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-lg border text-xs font-semibold cursor-pointer {{ $isSaved ? 'bg-amber-50 border-amber-300 text-amber-800' : 'border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                        {{ $isSaved ? 'Saved in Bookmarks' : 'Save Opportunity' }}
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 bg-slate-50 rounded-xl p-4 text-xs">
                <div>
                    <p class="text-slate-500">Location</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $job->location ?? 'Not specified' }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Work Mode</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $job->work_mode ? ucfirst($job->work_mode) : 'Flexible' }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Openings</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $job->openings }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Experience</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $job->experience_level ?? 'Fresher / Any' }}</p>
                </div>
                @if($job->duration)
                    <div>
                        <p class="text-slate-500">Duration</p>
                        <p class="font-semibold text-slate-900 mt-0.5">{{ $job->duration }}</p>
                    </div>
                @endif
                @if($job->stipend)
                    <div>
                        <p class="text-slate-500">Monthly Stipend</p>
                        <p class="font-semibold text-slate-900 mt-0.5">&#8377;{{ number_format((float)$job->stipend, 2) }}</p>
                    </div>
                @endif
                @if($job->salary_min || $job->salary_max)
                    <div>
                        <p class="text-slate-500">Annual Salary</p>
                        <p class="font-semibold text-slate-900 mt-0.5">&#8377;{{ number_format((float)$job->salary_min) }} - &#8377;{{ number_format((float)$job->salary_max) }}</p>
                    </div>
                @endif
                <div>
                    <p class="text-slate-500">Deadline</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $job->application_deadline?->format('d M Y') ?? 'Open' }}</p>
                </div>
            </div>

            <div class="space-y-4 text-sm text-slate-700 leading-relaxed">
                <div>
                    <h3 class="text-base font-bold text-slate-900 mb-1.5">Job Description</h3>
                    <div class="whitespace-pre-line">{{ $job->description }}</div>
                </div>

                @if($job->responsibilities)
                    <div>
                        <h3 class="text-base font-bold text-slate-900 mb-1.5">Responsibilities</h3>
                        <div class="whitespace-pre-line">{{ $job->responsibilities }}</div>
                    </div>
                @endif

                @if($job->requirements)
                    <div>
                        <h3 class="text-base font-bold text-slate-900 mb-1.5">Requirements &amp; Skills</h3>
                        <div class="whitespace-pre-line">{{ $job->requirements }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right: Application & Eligibility -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <h3 class="text-base font-bold text-slate-900">Eligibility &amp; Application</h3>

            @if($eligibilityCheck['eligible'])
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-xs text-emerald-800 font-medium">
                    You meet all eligibility criteria for this role.
                </div>
            @else
                <div class="rounded-lg bg-rose-50 border border-rose-200 p-3 text-xs text-rose-800 space-y-1">
                    <p class="font-bold">Eligibility Requirements Not Met:</p>
                    <ul class="list-disc list-inside">
                        @foreach($eligibilityCheck['reasons'] as $reason)
                            <li>{{ $reason }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($job->eligibility)
                <div class="text-xs text-slate-600 space-y-1 bg-slate-50 rounded-lg p-3">
                    @if($job->eligibility->min_cgpa)
                        <p><strong>Min CGPA:</strong> {{ $job->eligibility->min_cgpa }}</p>
                    @endif
                    @if($job->eligibility->max_backlogs !== null)
                        <p><strong>Max Backlogs:</strong> {{ $job->eligibility->max_backlogs }}</p>
                    @endif
                    @if(!empty($job->eligibility->eligible_departments))
                        <p><strong>Departments:</strong> {{ implode(', ', $job->eligibility->eligible_departments) }}</p>
                    @endif
                    @if(!empty($job->eligibility->eligible_graduation_years))
                        <p><strong>Graduation Years:</strong> {{ implode(', ', $job->eligibility->eligible_graduation_years) }}</p>
                    @endif
                </div>
            @endif

            @if($existingApplication && $existingApplication->status !== 'withdrawn')
                <div class="rounded-lg bg-blue-50 border border-blue-200 p-4 space-y-2">
                    <p class="text-xs font-bold text-blue-900">Application Status</p>
                    <x-status-badge :status="$existingApplication->status" />
                    <p class="text-xs text-blue-800">Applied on {{ $existingApplication->created_at->format('d M Y') }}</p>
                    <a href="{{ route('student.applications.index') }}" class="inline-block text-xs font-semibold text-blue-700 underline">
                        Track Application &rarr;
                    </a>
                </div>
            @elseif($job->isExpired())
                <div class="rounded-lg bg-slate-100 p-3 text-xs text-slate-600 font-semibold">
                    Applications closed on {{ $job->application_deadline->format('d M Y') }}.
                </div>
            @elseif(!$profile?->resume)
                <div class="rounded-lg bg-amber-50 border border-amber-200 p-4 space-y-2">
                    <p class="text-xs font-semibold text-amber-900">Upload a PDF resume before applying.</p>
                    <a href="{{ route('student.resume.edit') }}" class="inline-block px-3.5 py-2 rounded-lg bg-amber-600 text-white text-xs font-semibold">
                        Upload Resume
                    </a>
                </div>
            @elseif($eligibilityCheck['eligible'])
                <form method="POST" action="{{ route('student.jobs.apply', $job) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Cover Letter / Note (Optional)</label>
                        <textarea name="cover_letter" rows="4" placeholder="Highlight why you are a strong fit..."
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-blue-600 outline-none">{{ old('cover_letter') }}</textarea>
                    </div>
                    <p class="text-[11px] text-slate-500">Your active resume ({{ $profile->resume->original_name }}) will be attached.</p>
                    <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">
                        Submit Application
                    </button>
                </form>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-2 text-sm">
            <h3 class="text-base font-bold text-slate-900">About {{ $job->company->name }}</h3>
            @if($job->company->industry)
                <p class="text-xs text-slate-600"><strong>Industry:</strong> {{ $job->company->industry }}</p>
            @endif
            @if($job->company->city)
                <p class="text-xs text-slate-600"><strong>Location:</strong> {{ $job->company->city }}{{ $job->company->state ? ', ' . $job->company->state : '' }}</p>
            @endif
            @if($job->company->website)
                <p class="text-xs"><a href="{{ $job->company->website }}" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline">{{ $job->company->website }}</a></p>
            @endif
            @if($job->company->description)
                <p class="text-xs text-slate-600 pt-2">{{ $job->company->description }}</p>
            @endif
        </div>

        @if(isset($similarJobs) && $similarJobs->isNotEmpty())
            <div class="cc-card p-6 space-y-3">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Similar Opportunities</h3>
                @foreach($similarJobs as $sim)
                    <a href="{{ route('student.jobs.show', $sim) }}" class="block p-3 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-blue-500 transition">
                        <p class="text-xs font-bold text-slate-900 dark:text-white">{{ $sim->title }}</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $sim->company->name }} &bull; {{ $sim->location }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
