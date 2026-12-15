@extends('layouts.guest')

@section('title', 'Forgot Password | CareerConnect')

@section('content')
<div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Reset Password</h1>
        <p class="text-sm text-slate-500 mt-1">Enter your registered email address and we will send you a password reset link.</p>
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

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="you@example.com"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition cursor-pointer">
            Send Password Reset Link
        </button>
    </form>

    <div class="mt-5 text-center text-sm text-slate-600">
        <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Back to Login</a>
    </div>
</div>
@endsection
