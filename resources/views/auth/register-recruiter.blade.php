@extends('layouts.guest')

@section('title', 'Recruiter Registration | CareerConnect')

@section('content')
<div class="w-full max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Recruiter &amp; Company Registration</h1>
        <p class="text-sm text-slate-500 mt-1">Register your organization to hire campus talent. Your company will be verified by the Placement Office.</p>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.recruiter.store') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Your Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Recruiter Login Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Company Name *</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Official Company Email *</label>
                <input type="email" name="company_email" value="{{ old('company_email') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Industry</label>
                <input type="text" name="industry" value="{{ old('industry') }}" placeholder="e.g. Information Technology"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Company Website</label>
                <input type="url" name="website" value="{{ old('website') }}" placeholder="https://company.com"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">City</label>
                <input type="text" name="city" value="{{ old('city') }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Password *</label>
                <input type="password" name="password" required placeholder="Minimum 8 characters"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Confirm Password *</label>
                <input type="password" name="password_confirmation" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
            </div>
        </div>

        <div class="rounded-lg bg-amber-50 border border-amber-200 px-3.5 py-2.5 text-xs text-amber-800">
            Recruiter accounts start with <strong>Pending Company Verification</strong>. Once approved by the Placement Officer or Super Admin, you can publish jobs and internships.
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition cursor-pointer">
            Register as Recruiter
        </button>
    </form>

    <div class="mt-5 pt-4 border-t border-slate-100 text-center text-sm text-slate-600">
        Already registered? <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Sign In</a>
    </div>
</div>
@endsection
