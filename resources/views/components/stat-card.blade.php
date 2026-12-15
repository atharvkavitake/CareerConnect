@props([
    'title' => 'Metric',
    'value' => '0',
    'subtitle' => null,
    'accent' => 'blue',
    'href' => null,
])

@php
    $accents = [
        'blue' => 'bg-blue-50 text-blue-600 border-blue-200/70 dark:bg-blue-500/15 dark:text-blue-400 dark:border-blue-500/30',
        'teal' => 'bg-teal-50 text-teal-600 border-teal-200/70 dark:bg-teal-500/15 dark:text-teal-400 dark:border-teal-500/30',
        'emerald' => 'bg-emerald-50 text-emerald-600 border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-400 dark:border-emerald-500/30',
        'amber' => 'bg-amber-50 text-amber-600 border-amber-200/70 dark:bg-amber-500/15 dark:text-amber-400 dark:border-amber-500/30',
        'indigo' => 'bg-indigo-50 text-indigo-600 border-indigo-200/70 dark:bg-indigo-500/15 dark:text-indigo-400 dark:border-indigo-500/30',
        'rose' => 'bg-rose-50 text-rose-600 border-rose-200/70 dark:bg-rose-500/15 dark:text-rose-400 dark:border-rose-500/30',
    ];
    $iconClass = $accents[$accent] ?? $accents['blue'];
@endphp

@if($href)
<a href="{{ $href }}" class="cc-card cc-card-hover block p-5 group">
@else
<div class="cc-card p-5">
@endif
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $title }}</p>
            <p class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-slate-50">{{ $value }}</p>
            @if($subtitle)
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 truncate">{{ $subtitle }}</p>
            @endif
        </div>
        <div class="w-10 h-10 rounded-xl border flex items-center justify-center shrink-0 {{ $iconClass }}">
            @if(isset($icon))
                {{ $icon }}
            @else
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                </svg>
            @endif
        </div>
    </div>
@if($href)
</a>
@else
</div>
@endif
