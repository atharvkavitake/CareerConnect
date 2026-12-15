@extends('layouts.app')

@section('title', 'Post Opportunity')
@section('page-title', 'Create Job / Internship')

@section('content')
<form method="POST" action="{{ route('recruiter.jobs.store') }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-6">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-1">Job / Internship Title *</label>
            <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Software Engineer / Data Science Intern"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Employment Type *</label>
            <select name="employment_type" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                @foreach(['full_time' => 'Full Time', 'internship' => 'Internship', 'part_time' => 'Part Time', 'contract' => 'Contract'] as $val => $label)
                    <option value="{{ $val }}" @selected(old('employment_type', $defaultType) === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Job Category</label>
            <select name="job_category_id" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('job_category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Work Mode</label>
            <select name="work_mode" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                <option value="">Select Work Mode</option>
                @foreach(['onsite' => 'On-site', 'remote' => 'Remote', 'hybrid' => 'Hybrid'] as $val => $label)
                    <option value="{{ $val }}" @selected(old('work_mode') === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Location</label>
            <input type="text" name="location" value="{{ old('location') }}" placeholder="e.g. Pune, Bengaluru, Remote"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Experience Level</label>
            <select name="experience_level" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                <option value="">Select Experience</option>
                @foreach(['Fresher', '0-1 Years', '1-3 Years', '3-5 Years', '5+ Years'] as $lvl)
                    <option value="{{ $lvl }}" @selected(old('experience_level') === $lvl)>{{ $lvl }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Internship Duration (if internship)</label>
            <input type="text" name="duration" value="{{ old('duration') }}" placeholder="e.g. 6 Months"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Minimum Salary (&#8377;/year)</label>
            <input type="number" step="0.01" min="0" name="salary_min" value="{{ old('salary_min') }}"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Maximum Salary (&#8377;/year)</label>
            <input type="number" step="0.01" min="0" name="salary_max" value="{{ old('salary_max') }}"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Internship Stipend (&#8377;/month)</label>
            <input type="number" step="0.01" min="0" name="stipend" value="{{ old('stipend') }}"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Vacancies *</label>
                <input type="number" name="openings" min="1" max="1000" value="{{ old('openings', 1) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Deadline</label>
                <input type="date" name="application_deadline" min="{{ now()->toDateString() }}" value="{{ old('application_deadline') }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-1">Job Description *</label>
            <textarea name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description') }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-1">Responsibilities</label>
            <textarea name="responsibilities" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('responsibilities') }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-1">Required Skills &amp; Qualifications</label>
            <textarea name="requirements" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('requirements') }}</textarea>
        </div>
    </div>

    <div class="border-t border-slate-200 pt-5 space-y-4">
        <h3 class="text-base font-bold text-slate-900">Eligibility Criteria (Optional)</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Minimum CGPA</label>
                <input type="number" step="0.01" min="0" max="10" name="min_cgpa" value="{{ old('min_cgpa') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Max Active Backlogs</label>
                <input type="number" min="0" max="50" name="max_backlogs" value="{{ old('max_backlogs') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Graduation Years (comma-separated)</label>
                <input type="text" name="eligible_graduation_years" value="{{ old('eligible_graduation_years') }}" placeholder="e.g. 2026, 2027"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
        @if($departments->isNotEmpty())
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-2">Eligible Departments (leave unchecked for all)</label>
                <div class="flex flex-wrap gap-3">
                    @foreach($departments as $dept)
                        <label class="inline-flex items-center gap-1.5 text-xs text-slate-700">
                            <input type="checkbox" name="eligible_departments[]" value="{{ $dept->name }}" class="rounded border-slate-300 text-blue-600">
                            <span>{{ $dept->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
        <a href="{{ route('recruiter.jobs.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-200 text-sm font-semibold text-slate-700">Cancel</a>
        <button type="submit" name="action" value="draft" class="px-5 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold cursor-pointer">
            Save as Draft
        </button>
        <button type="submit" name="action" value="publish" class="px-6 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">
            Publish Opportunity
        </button>
    </div>
</form>
@endsection
