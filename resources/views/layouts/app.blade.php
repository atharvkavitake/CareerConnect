@php
    $user = auth()->user();
    $roleSlug = $user?->role?->slug;
    $unreadCount = $user ? $user->unreadNotifications()->count() : 0;
    $recentNotifications = $user ? $user->notifications()->latest()->take(6)->get() : collect();

    $navItems = match ($roleSlug) {
        'student' => [
            ['label' => 'Dashboard', 'route' => 'dashboard.student', 'pattern' => 'dashboard.student', 'icon' => 'home'],
            ['label' => 'My Profile', 'route' => 'student.profile.edit', 'pattern' => 'student.profile.*', 'icon' => 'user'],
            ['label' => 'Academic Records', 'route' => 'student.education.index', 'pattern' => 'student.education.*', 'icon' => 'academic'],
            ['label' => 'Skills Matrix', 'route' => 'student.skills.edit', 'pattern' => 'student.skills.*', 'icon' => 'sparkles'],
            ['label' => 'My Resume', 'route' => 'student.resume.edit', 'pattern' => 'student.resume.*', 'icon' => 'document'],
            ['label' => 'Browse Jobs', 'route' => 'student.jobs.index', 'pattern' => 'student.jobs.*', 'icon' => 'briefcase'],
            ['label' => 'Browse Internships', 'route' => 'student.internships.index', 'pattern' => 'student.internships.*', 'icon' => 'internship'],
            ['label' => 'Saved Jobs', 'route' => 'student.saved-jobs.index', 'pattern' => 'student.saved-jobs.*', 'icon' => 'bookmark'],
            ['label' => 'My Applications', 'route' => 'student.applications.index', 'pattern' => 'student.applications.*', 'icon' => 'clipboard'],
            ['label' => 'Placement Drives', 'route' => 'student.drives.index', 'pattern' => 'student.drives.*', 'icon' => 'calendar'],
            ['label' => 'My Interviews', 'route' => 'student.interviews.index', 'pattern' => 'student.interviews.*', 'icon' => 'video'],
            ['label' => 'My Offers', 'route' => 'student.offers.index', 'pattern' => 'student.offers.*', 'icon' => 'award'],
        ],
        'recruiter' => [
            ['label' => 'Dashboard', 'route' => 'dashboard.recruiter', 'pattern' => 'dashboard.recruiter', 'icon' => 'home'],
            ['label' => 'Company Profile', 'route' => 'recruiter.company.edit', 'pattern' => 'recruiter.company.*', 'icon' => 'building'],
            ['label' => 'Manage Jobs', 'route' => 'recruiter.jobs.index', 'pattern' => 'recruiter.jobs.index', 'icon' => 'briefcase'],
            ['label' => 'Post New Job', 'route' => 'recruiter.jobs.create', 'pattern' => 'recruiter.jobs.create', 'icon' => 'plus'],
            ['label' => 'Manage Internships', 'route' => 'recruiter.internships.index', 'pattern' => 'recruiter.internships.*', 'icon' => 'internship'],
            ['label' => 'Post Internship', 'route' => 'recruiter.jobs.create', 'params' => ['type' => 'internship'], 'pattern' => 'recruiter.jobs.create.internship', 'icon' => 'plus'],
            ['label' => 'Applicants', 'route' => 'recruiter.applications.index', 'pattern' => 'recruiter.applications.*', 'icon' => 'users'],
            ['label' => 'Shortlisted Students', 'route' => 'recruiter.applications.index', 'params' => ['status' => 'shortlisted'], 'pattern' => 'recruiter.applications.shortlisted', 'icon' => 'sparkles'],
            ['label' => 'Interviews', 'route' => 'recruiter.interviews.index', 'pattern' => 'recruiter.interviews.*', 'icon' => 'video'],
            ['label' => 'Offers', 'route' => 'recruiter.offers.index', 'pattern' => 'recruiter.offers.*', 'icon' => 'award'],
        ],
        'placement_officer' => [
            ['label' => 'Dashboard', 'route' => 'dashboard.placement-officer', 'pattern' => 'dashboard.placement-officer', 'icon' => 'home'],
            ['label' => 'Students', 'route' => 'placement.students.index', 'pattern' => 'placement.students.*', 'icon' => 'users'],
            ['label' => 'Company Verification', 'route' => 'placement.companies.index', 'pattern' => 'placement.companies.*', 'icon' => 'building'],
            ['label' => 'Job Moderation', 'route' => 'placement.jobs.index', 'pattern' => 'placement.jobs.*', 'icon' => 'briefcase'],
            ['label' => 'Placement Drives', 'route' => 'placement.drives.index', 'pattern' => 'placement.drives.*', 'icon' => 'calendar'],
            ['label' => 'Applications', 'route' => 'placement.applications.index', 'pattern' => 'placement.applications.*', 'icon' => 'clipboard'],
            ['label' => 'Interviews', 'route' => 'placement.interviews.index', 'pattern' => 'placement.interviews.*', 'icon' => 'video'],
            ['label' => 'Offers', 'route' => 'placement.offers.index', 'pattern' => 'placement.offers.*', 'icon' => 'award'],
            ['label' => 'Announcements', 'route' => 'placement.announcements.index', 'pattern' => 'placement.announcements.*', 'icon' => 'megaphone'],
            ['label' => 'Placement Reports', 'route' => 'placement.reports.index', 'pattern' => 'placement.reports.*', 'icon' => 'chart'],
        ],
        'super_admin' => [
            ['label' => 'Dashboard', 'route' => 'dashboard.admin', 'pattern' => 'dashboard.admin', 'icon' => 'home'],
            ['label' => 'Manage Users', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'users'],
            ['label' => 'Manage Students', 'route' => 'admin.users.index', 'params' => ['role_slug' => 'student'], 'pattern' => 'admin.users.students', 'icon' => 'academic'],
            ['label' => 'Manage Recruiters', 'route' => 'admin.users.index', 'params' => ['role_slug' => 'recruiter'], 'pattern' => 'admin.users.recruiters', 'icon' => 'briefcase'],
            ['label' => 'Placement Officers', 'route' => 'admin.users.index', 'params' => ['role_slug' => 'placement_officer'], 'pattern' => 'admin.users.officers', 'icon' => 'user'],
            ['label' => 'Roles & Permissions', 'route' => 'admin.roles.index', 'pattern' => 'admin.roles.*', 'icon' => 'shield'],
            ['label' => 'Manage Companies', 'route' => 'admin.companies.index', 'pattern' => 'admin.companies.*', 'icon' => 'building'],
            ['label' => 'Manage Jobs', 'route' => 'admin.jobs.index', 'pattern' => 'admin.jobs.*', 'icon' => 'briefcase'],
            ['label' => 'Manage Internships', 'route' => 'admin.internships.index', 'pattern' => 'admin.internships.*', 'icon' => 'internship'],
            ['label' => 'Placement Reports', 'route' => 'admin.reports.index', 'pattern' => 'admin.reports.*', 'icon' => 'chart'],
            ['label' => 'Activity Logs', 'route' => 'admin.logs.index', 'pattern' => 'admin.logs.*', 'icon' => 'document'],
            ['label' => 'Master Data', 'route' => 'admin.system.index', 'pattern' => 'admin.system.*', 'icon' => 'cog'],
        ],
        default => [],
    };
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | CareerConnect</title>
    <x-theme-boot />
    @vite(['resources/css/dashboard.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] dark:bg-[#0B1120] text-[#0F172A] dark:text-[#F8FAFC] antialiased">
<div class="min-h-screen flex">
    <!-- Mobile backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-30 hidden lg:hidden" onclick="window.toggleSidebar()"></div>

    <!-- Collapsible Left Sidebar -->
    <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-64 bg-[#172554] dark:bg-[#111827] text-slate-100 border-r border-blue-950/40 dark:border-slate-800 flex flex-col shrink-0 -translate-x-full lg:translate-x-0 transition-all duration-200 no-print">
        <div class="px-4 h-16 border-b border-white/10 dark:border-slate-800 flex items-center justify-between gap-2">
            <a href="{{ route($user->dashboardRoute()) }}" class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-blue-500 text-white font-extrabold flex items-center justify-center text-sm shrink-0 shadow-xs">CC</div>
                <span class="sidebar-text text-lg font-extrabold tracking-tight text-white truncate">
                    Career<span class="text-teal-300">Connect</span>
                </span>
            </a>
            <button type="button" class="lg:hidden p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10" onclick="window.toggleSidebar()" aria-label="Close sidebar">✕</button>
        </div>

        <div class="sidebar-role-block px-4 py-3 border-b border-white/10 dark:border-slate-800/80 bg-black/10">
            <p class="text-[10px] uppercase tracking-widest font-bold text-blue-200/70 dark:text-slate-400">Workspace Portal</p>
            <p class="text-xs font-bold text-teal-300 mt-0.5">{{ $user?->role?->name ?? 'User' }}</p>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1" aria-label="Sidebar Navigation">
            @foreach($navItems as $item)
                @if(Route::has($item['route']))
                    @php
                        $params = $item['params'] ?? [];
                        $href = route($item['route'], $params);
                        $isParamMatch = empty($params)
                            ? (request()->routeIs($item['pattern']) && !request()->hasAny(['type', 'status', 'role_slug']))
                            : collect($params)->every(fn ($val, $key) => request()->query($key) === $val);
                        $active = !empty($params) ? (request()->routeIs($item['route']) && $isParamMatch) : (request()->routeIs($item['pattern']) && (empty($params) || $isParamMatch));
                    @endphp
                    <a href="{{ $href }}"
                       title="{{ $item['label'] }}"
                       class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ $active ? 'bg-blue-600 text-white shadow-sm' : 'text-blue-100/85 dark:text-slate-300 hover:bg-white/10 dark:hover:bg-slate-800 hover:text-white' }}">
                        <span class="w-4 h-4 shrink-0 opacity-90">
                            @switch($item['icon'] ?? 'home')
                                @case('user')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0"/></svg>
                                    @break
                                @case('academic')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>
                                    @break
                                @case('briefcase')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    @break
                                @case('internship')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                    @break
                                @case('document')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    @break
                                @case('calendar')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                    @break
                                @case('video')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/></svg>
                                    @break
                                @case('award')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35"/></svg>
                                    @break
                                @case('building')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                                    @break
                                @case('users')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                                    @break
                                @case('chart')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                                    @break
                                @case('plus')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    @break
                                @case('cog')
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    @break
                                @default
                                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                            @endswitch
                        </span>
                        <span class="sidebar-text truncate">{{ $item['label'] }}</span>
                    </a>
                @endif
            @endforeach

            @if(Route::has('notifications.index'))
                <a href="{{ route('notifications.index') }}" title="Notifications"
                   class="sidebar-nav-link flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('notifications.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-blue-100/85 dark:text-slate-300 hover:bg-white/10 dark:hover:bg-slate-800 hover:text-white' }}">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-4 h-4 shrink-0 opacity-90" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                        </svg>
                        <span class="sidebar-text truncate">Notifications</span>
                    </span>
                    @if($unreadCount > 0)
                        <span class="sidebar-text px-2 py-0.5 text-[10px] rounded-full bg-rose-500 text-white font-bold">{{ $unreadCount }}</span>
                    @endif
                </a>
            @endif

            @if(Route::has('settings.index'))
                <a href="{{ route('settings.index') }}" title="Account Settings"
                   class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('settings.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-blue-100/85 dark:text-slate-300 hover:bg-white/10 dark:hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0 opacity-90" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="sidebar-text truncate">Settings</span>
                </a>
            @endif
        </nav>

        <div class="p-3.5 border-t border-white/10 dark:border-slate-800 bg-black/15">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-blue-500/25 border border-blue-400/40 text-blue-200 flex items-center justify-center font-bold text-sm shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="sidebar-user-meta min-w-0">
                    <p class="text-xs font-bold text-white truncate">{{ $user->name }}</p>
                    <p class="text-[11px] text-blue-200/70 dark:text-slate-400 truncate">{{ $user->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Logout" class="w-full py-2 px-3 rounded-xl bg-white/10 hover:bg-rose-600 text-slate-100 text-xs font-semibold transition flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                    </svg>
                    <span class="sidebar-text">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Sticky Top Header -->
        <header class="sticky top-0 z-20 bg-white/95 dark:bg-slate-900/95 backdrop-blur border-b border-slate-200 dark:border-slate-800 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4 no-print">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="window.toggleSidebar()" aria-label="Toggle sidebar"
                        class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white truncate">@yield('page-title', 'Dashboard')</h1>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ url('/') }}" class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:border-blue-500">
                    Public Portal
                </a>

                <x-theme-toggle />

                <!-- Notification Bell & Dropdown -->
                <div class="relative">
                    <button type="button" onclick="window.toggleNotifications()" class="relative p-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-blue-500 hover:text-blue-600 dark:hover:text-blue-400 transition cursor-pointer" aria-label="Notifications">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center">
                                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 sm:w-96 cc-card shadow-2xl z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between bg-slate-50 dark:bg-slate-900/80">
                            <span class="text-sm font-bold text-slate-900 dark:text-white">Notifications ({{ $unreadCount }} unread)</span>
                            @if($unreadCount > 0 && Route::has('notifications.mark-all'))
                                <form method="POST" action="{{ route('notifications.mark-all') }}">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline cursor-pointer">Mark all read</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-700">
                            @forelse($recentNotifications as $notif)
                                <div class="px-4 py-3 {{ $notif->read_at ? '' : 'bg-blue-50/50 dark:bg-blue-500/10' }}">
                                    <p class="text-xs font-bold text-slate-900 dark:text-slate-100">{{ $notif->data['title'] ?? 'Update' }}</p>
                                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5 line-clamp-2">{{ $notif->data['message'] ?? '' }}</p>
                                    <div class="mt-1.5 flex items-center justify-between text-[11px] text-slate-400">
                                        <span>{{ $notif->created_at->diffForHumans() }}</span>
                                        @if(!$notif->read_at && Route::has('notifications.read'))
                                            <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                                                @csrf
                                                <button type="submit" class="text-blue-600 dark:text-blue-400 font-semibold hover:underline cursor-pointer">Mark read</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-500 dark:text-slate-400">No notifications yet.</div>
                            @endforelse
                        </div>
                        @if(Route::has('notifications.index'))
                            <a href="{{ route('notifications.index') }}" class="block text-center py-2.5 text-xs font-semibold text-blue-600 dark:text-blue-400 bg-slate-50 dark:bg-slate-900/70 hover:bg-slate-100 dark:hover:bg-slate-800 border-t border-slate-200 dark:border-slate-700">
                                View All Notifications &rarr;
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Body -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div role="status" class="mb-5 rounded-xl border border-emerald-200 dark:border-emerald-500/30 bg-emerald-50 dark:bg-emerald-500/15 px-4 py-3 text-sm font-medium text-emerald-800 dark:text-emerald-200 flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div role="alert" class="mb-5 rounded-xl border border-rose-200 dark:border-rose-500/30 bg-rose-50 dark:bg-rose-500/15 px-4 py-3 text-sm font-medium text-rose-800 dark:text-rose-200">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('status'))
                <div role="status" class="mb-5 rounded-xl border border-blue-200 dark:border-blue-500/30 bg-blue-50 dark:bg-blue-500/15 px-4 py-3 text-sm font-medium text-blue-800 dark:text-blue-200">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="mb-5 rounded-xl border border-rose-200 dark:border-rose-500/30 bg-rose-50 dark:bg-rose-500/15 px-4 py-3 text-sm text-rose-800 dark:text-rose-200">
                    <p class="font-bold mb-1">Please fix the following errors:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
