@props(['status' => 'default'])

@php
    $normalized = strtolower((string) $status);
    $styles = match ($normalized) {
        'approved', 'active', 'published', 'selected', 'offered', 'accepted', 'passed', 'completed', 'placed', 'eligible'
            => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/15 dark:text-emerald-300 dark:ring-emerald-400/30',
        'shortlisted', 'interview_scheduled', 'ongoing', 'recommended', 'recommend', 'strongly_recommend', 'full_time', 'internship'
            => 'bg-blue-50 text-blue-700 ring-blue-600/20 dark:bg-blue-500/15 dark:text-blue-300 dark:ring-blue-400/30',
        'pending', 'under_review', 'applied', 'upcoming', 'scheduled', 'rescheduled', 'on_hold', 'registered', 'draft', 'part_time', 'contract'
            => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/15 dark:text-amber-300 dark:ring-amber-400/30',
        'rejected', 'declined', 'suspended', 'closed', 'cancelled', 'failed', 'withdrawn', 'inactive', 'expired', 'do_not_recommend', 'ineligible'
            => 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/15 dark:text-rose-300 dark:ring-rose-400/30',
        default => 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-slate-700/60 dark:text-slate-300 dark:ring-slate-500/30',
    };
    $label = ucwords(str_replace('_', ' ', (string) $status));
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {$styles}"]) }}>
    {{ $label }}
</span>
