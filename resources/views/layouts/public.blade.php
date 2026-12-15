<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CareerConnect | Smart Campus Placement Platform')</title>
    <x-theme-boot />
    @vite(['resources/css/dashboard.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F8FAFC] dark:bg-[#0B1120] text-[#0F172A] dark:text-[#F8FAFC] antialiased">
    <!-- Sticky Responsive Public Navbar -->
    <header class="sticky top-0 z-40 border-b border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-extrabold flex items-center justify-center text-sm shadow-xs">CC</div>
                <span class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">Career<span class="text-blue-600 dark:text-blue-400">Connect</span></span>
            </a>

            <nav class="hidden lg:flex items-center gap-6 text-sm font-semibold text-slate-600 dark:text-slate-300">
                <a href="{{ url('/') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Home</a>
                <a href="{{ url('/#about') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">About</a>
                <a href="{{ route('public.jobs.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition {{ request()->routeIs('public.jobs.*') ? 'text-blue-600 dark:text-blue-400' : '' }}">Browse Jobs</a>
                <a href="{{ route('public.internships.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition {{ request()->routeIs('public.internships.*') ? 'text-blue-600 dark:text-blue-400' : '' }}">Internships</a>
                <a href="{{ route('public.companies.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition {{ request()->routeIs('public.companies.*') ? 'text-blue-600 dark:text-blue-400' : '' }}">Companies</a>
                <a href="{{ url('/#contact') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Contact</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <x-theme-toggle />

                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="cc-btn-primary px-4 py-2 text-xs sm:text-sm">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex cc-btn-secondary px-4 py-2 text-xs sm:text-sm">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="cc-btn-primary px-4 py-2 text-xs sm:text-sm">
                        Register
                    </a>
                @endauth

                <button type="button" onclick="document.getElementById('public-mobile-menu').classList.toggle('hidden')"
                        aria-label="Toggle navigation menu"
                        class="lg:hidden p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="public-mobile-menu" class="hidden lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-4 space-y-2 text-sm font-semibold">
            <a href="{{ url('/') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Home</a>
            <a href="{{ url('/#about') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">About</a>
            <a href="{{ route('public.jobs.index') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Browse Jobs</a>
            <a href="{{ route('public.internships.index') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Internships</a>
            <a href="{{ route('public.companies.index') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Companies</a>
            <a href="{{ url('/#contact') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Contact</a>
            @guest
                <div class="pt-2 flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center cc-btn-secondary py-2 text-xs">Login</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center cc-btn-primary py-2 text-xs">Register</a>
                </div>
            @endguest
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>
