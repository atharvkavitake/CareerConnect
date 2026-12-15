@props(['showLabel' => false])

<button type="button"
        data-theme-toggle
        onclick="window.toggleTheme && window.toggleTheme()"
        aria-label="Toggle color theme"
        aria-pressed="false"
        {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:border-blue-500 hover:text-blue-600 dark:hover:text-blue-400 transition cursor-pointer']) }}>
    {{-- Sun Icon (shown in dark mode to switch to light) --}}
    <svg data-icon="sun" class="hidden w-4 h-4 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M7.05 7.05L5.636 5.636m12.728 0l-1.414 1.414M7.05 16.95l-1.414 1.414M12 8a4 4 0 100 8 4 4 0 000-8z"/>
    </svg>
    {{-- Moon Icon (shown in light mode to switch to dark) --}}
    <svg data-icon="moon" class="w-4 h-4 text-slate-600 dark:text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
    </svg>
    @if($showLabel)
        <span data-theme-label>Dark Mode</span>
    @endif
</button>
