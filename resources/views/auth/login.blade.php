@extends('layouts.guest')

@section('title', 'Login | CareerConnect')

@section('content')
<div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Welcome Back</h1>
        <p class="text-sm text-slate-500 mt-1">Sign in to your CareerConnect account</p>
    </div>

    @if(session('status'))
        <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="you@example.com"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-600 hover:underline">Forgot password?</a>
            </div>
            <input type="password" id="password" name="password" required
                   placeholder="Enter your password"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600">
            <span>Keep me signed in</span>
        </label>

        <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition cursor-pointer">
            Sign In
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center space-y-2 text-sm text-slate-600">
        <p>New student? <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Create Student Account</a></p>
        <p>Hiring for a company? <a href="{{ route('register.recruiter') }}" class="text-blue-600 font-semibold hover:underline">Register as Recruiter</a></p>
    </div>
</div>
@endsection
