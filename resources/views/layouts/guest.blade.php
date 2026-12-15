<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CareerConnect')</title>
    <x-theme-boot />
    @vite(['resources/css/dashboard.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F8FAFC] dark:bg-[#0B1120] text-[#0F172A] dark:text-[#F8FAFC] antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur px-4 sm:px-6 py-3.5">
        <div class="max-w-6xl mx-auto flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-blue-600 text-white font-extrabold flex items-center justify-center text-xs">CC</div>
                <span class="text-lg font-extrabold tracking-tight text-slate-900 dark:text-white">
                    Career<span class="text-blue-600 dark:text-blue-400">Connect</span>
                </span>
            </a>

            <div class="flex items-center gap-2.5 text-xs sm:text-sm font-semibold">
                <x-theme-toggle />
                <a href="{{ route('public.jobs.index') }}" class="hidden sm:inline-flex text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 px-2.5 py-1.5">Jobs</a>
                <a href="{{ route('login') }}" class="cc-btn-secondary px-3.5 py-2 text-xs">Login</a>
                <a href="{{ route('register') }}" class="cc-btn-primary px-3.5 py-2 text-xs">Register</a>
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-10">
        @yield('content')
    </main>

    <footer class="py-5 text-center text-xs text-slate-500 dark:text-slate-400 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
        &copy; {{ date('Y') }} CareerConnect &mdash; Smart Campus Placement &amp; Internship Management System
    </footer>
</body>
</html>
