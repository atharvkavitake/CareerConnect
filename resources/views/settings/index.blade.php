@extends('layouts.app')

@section('title', 'Account Settings')
@section('page-title', 'Account & Theme Settings')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Basic Account Info -->
    <div class="cc-card p-6 space-y-4">
        <div>
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Account Profile</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Update your display name and contact phone number.</p>
        </div>

        <form method="POST" action="{{ route('settings.profile') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-xl border px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Email Address</label>
                <input type="email" value="{{ $user->email }}" disabled
                       class="w-full rounded-xl border px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full rounded-xl border px-3.5 py-2.5 text-sm">
            </div>

            <button type="submit" class="cc-btn-primary px-5 py-2.5 text-xs">Save Account Details</button>
        </form>
    </div>

    <!-- Change Password -->
    <div class="cc-card p-6 space-y-4">
        <div>
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Security &amp; Password</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Keep your CareerConnect account protected with a strong password.</p>
        </div>

        <form method="POST" action="{{ route('settings.password') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Current Password *</label>
                <input type="password" name="current_password" required class="w-full rounded-xl border px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">New Password *</label>
                <input type="password" name="password" required placeholder="Minimum 8 characters" class="w-full rounded-xl border px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Confirm New Password *</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-xl border px-3.5 py-2.5 text-sm">
            </div>

            <button type="submit" class="cc-btn-primary px-5 py-2.5 text-xs">Update Password</button>
        </form>
    </div>

    <!-- Appearance & Theme -->
    <div class="lg:col-span-2 cc-card p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Appearance &amp; Theme Preference</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                Switch between Light Mode and Dark Mode. Your preference is saved in your browser and persists across sessions.
            </p>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <button type="button" onclick="window.CareerConnectTheme.set('light')" class="cc-btn-secondary px-4 py-2 text-xs">Light Mode</button>
            <button type="button" onclick="window.CareerConnectTheme.set('dark')" class="cc-btn-primary px-4 py-2 text-xs">Dark Mode</button>
        </div>
    </div>
</div>
@endsection
