<footer class="border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/95 transition-colors no-print">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-1 space-y-3">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-extrabold flex items-center justify-center text-sm shadow-xs">CC</div>
                    <span class="text-lg font-extrabold tracking-tight text-slate-900 dark:text-white">Career<span class="text-blue-600 dark:text-blue-400">Connect</span></span>
                </a>
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                    Smart Campus Placement &amp; Internship Management System connecting students, recruiters, and placement officers across India.
                </p>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-slate-100 mb-3">Opportunities</h4>
                <ul class="space-y-2 text-xs text-slate-600 dark:text-slate-400">
                    <li><a href="{{ route('public.jobs.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Browse Jobs</a></li>
                    <li><a href="{{ route('public.internships.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Explore Internships</a></li>
                    <li><a href="{{ route('public.companies.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Partner Companies</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-slate-100 mb-3">Portals</h4>
                <ul class="space-y-2 text-xs text-slate-600 dark:text-slate-400">
                    <li><a href="{{ route('login') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Sign In</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Student Registration</a></li>
                    <li><a href="{{ route('register.recruiter') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Recruiter Registration</a></li>
                </ul>
            </div>

            <div id="contact">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-slate-100 mb-3">Placement Cell Contact</h4>
                <ul class="space-y-2 text-xs text-slate-600 dark:text-slate-400">
                    <li>placement-cell@careerconnect.test</li>
                    <li>Kolhapur &bull; Pune &bull; Bengaluru &bull; Mumbai</li>
                    <li>Mon &ndash; Sat, 9:00 AM &ndash; 6:00 PM IST</li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 dark:text-slate-400">
            <p>&copy; {{ date('Y') }} CareerConnect. All rights reserved.</p>
            <p>Built with Laravel 13 &bull; Smart Campus Placement Platform</p>
        </div>
    </div>
</footer>
