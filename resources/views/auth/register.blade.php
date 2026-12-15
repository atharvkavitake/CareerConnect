@extends('layouts.guest')

@section('title', 'Student Registration | CareerConnect')

@section('content')
<div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Create Student Account</h1>
        <p class="text-sm text-slate-500 mt-1">Register as a student to explore campus placements &amp; internships</p>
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

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Full Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name"
                   placeholder="Enter your full name"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                   placeholder="Enter your email"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
            <input type="password" id="password" name="password" required autocomplete="new-password"
                   placeholder="Minimum 8 characters"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Re-enter your password"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
        </div>

        <div class="rounded-lg bg-blue-50 border border-blue-100 px-3.5 py-2.5 text-xs text-blue-800">
            Account type: <strong>Student</strong> (assigned automatically).
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition cursor-pointer">
            Create Student Account
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center space-y-2 text-sm text-slate-600">
        <p>Already have an account? <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Login</a></p>
        <p>Are you a recruiter? <a href="{{ route('register.recruiter') }}" class="text-blue-600 font-semibold hover:underline">Register Company &amp; Recruiter</a></p>
    </div>
</div>
@endsection
