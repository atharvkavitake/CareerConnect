@extends('layouts.guest')

@section('title', 'Set New Password | CareerConnect')

@section('content')
<div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Set New Password</h1>
        <p class="text-sm text-slate-500 mt-1">Choose a strong new password for your account.</p>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email', $request->email) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">New Password</label>
            <input type="password" id="password" name="password" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 outline-none">
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition cursor-pointer">
            Reset Password
        </button>
    </form>
</div>
@endsection
