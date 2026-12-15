@extends('layouts.app')

@section('title', 'My Profile')
@section('page-title', 'My Student Profile')

@section('content')
<form method="POST" action="{{ route('student.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-xl border border-slate-200 p-6 flex flex-col sm:flex-row items-start sm:items-center gap-5">
        <div class="w-20 h-20 rounded-full bg-blue-50 border border-blue-200 overflow-hidden flex items-center justify-center shrink-0">
            @if($profile?->profile_picture)
                <img src="{{ route('student.profile.avatar', $profile) }}" alt="Profile picture" class="w-full h-full object-cover">
            @else
                <span class="text-2xl font-bold text-blue-600">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            @endif
        </div>
        <div class="flex-1">
            <h2 class="text-lg font-bold text-slate-900">{{ $user->name }}</h2>
            <p class="text-sm text-slate-500">{{ $user->email }}</p>
            <div class="mt-3">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Upload Profile Picture (JPG, PNG, WEBP max 2MB)</label>
                <input type="file" name="profile_picture" accept="image/jpeg,image/png,image/webp"
                       class="block w-full max-w-sm text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold hover:file:bg-blue-100">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Personal Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
                <input type="email" value="{{ $user->email }}" disabled
                       class="w-full rounded-lg border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone', $profile?->phone) }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $profile?->date_of_birth?->format('Y-m-d')) }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Gender</label>
                <select name="gender" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-blue-600 outline-none">
                    <option value="">Select Gender</option>
                    @foreach(['Male', 'Female', 'Other', 'Prefer not to say'] as $gender)
                        <option value="{{ $gender }}" @selected(old('gender', $profile?->gender) === $gender)>{{ $gender }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">City</label>
                <input type="text" name="city" value="{{ old('city', $profile?->city) }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">State</label>
                <input type="text" name="state" value="{{ old('state', $profile?->state) }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">PIN Code</label>
                <input type="text" name="pincode" value="{{ old('pincode', $profile?->pincode) }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Address</label>
                <textarea name="address" rows="2" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">{{ old('address', $profile?->address) }}</textarea>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-base font-bold text-slate-900">Academic Details</h3>
            <a href="{{ route('student.education.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Manage Past Education Records &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Department</label>
                @if($departments->isNotEmpty())
                    <select name="department_id" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-blue-600 outline-none mb-2">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" @selected(old('department_id', $profile?->department_id) == $dept->id)>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                @endif
                <input type="text" name="department" value="{{ old('department', $profile?->department) }}"
                       placeholder="Department name (e.g. Computer Engineering)"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Course / Program</label>
                @if($courses->isNotEmpty())
                    <select name="course_id" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-blue-600 outline-none mb-2">
                        <option value="">Select Course</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" @selected(old('course_id', $profile?->course_id) == $course->id)>{{ $course->name }}</option>
                        @endforeach
                    </select>
                @endif
                <input type="text" name="course" value="{{ old('course', $profile?->course) }}"
                       placeholder="Course (e.g. B.Tech, MCA, B.Sc)"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Enrollment Number</label>
                <input type="text" name="enrollment_number" value="{{ old('enrollment_number', $profile?->enrollment_number) }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Graduation Year</label>
                <input type="number" name="graduation_year" min="2020" max="2100" value="{{ old('graduation_year', $profile?->graduation_year) }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Current CGPA (Out of 10)</label>
                <input type="number" name="cgpa" min="0" max="10" step="0.01" value="{{ old('cgpa', $profile?->cgpa) }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Active Backlogs</label>
                <input type="number" name="active_backlogs" min="0" max="50" value="{{ old('active_backlogs', $profile?->active_backlogs ?? 0) }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Professional Summary &amp; Links</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">About Me</label>
                <textarea name="bio" rows="3" placeholder="Write a short professional introduction..."
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">{{ old('bio', $profile?->bio) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">LinkedIn URL</label>
                <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile?->linkedin_url) }}" placeholder="https://linkedin.com/in/..."
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">GitHub URL</label>
                <input type="url" name="github_url" value="{{ old('github_url', $profile?->github_url) }}" placeholder="https://github.com/..."
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Portfolio Website</label>
                <input type="url" name="portfolio_url" value="{{ old('portfolio_url', $profile?->portfolio_url) }}" placeholder="https://yourportfolio.com"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="px-6 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition cursor-pointer">
            Save Profile Changes
        </button>
    </div>
</form>
@endsection
