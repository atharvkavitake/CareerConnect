@props(['id', 'title' => 'Details'])

<div id="{{ $id }}" data-modal aria-hidden="true" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
    <div class="cc-card w-full max-w-lg p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-3">
            <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ $title }}</h3>
            <button type="button" onclick="window.closeModal('{{ $id }}')" aria-label="Close modal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-white cursor-pointer">
                ✕
            </button>
        </div>
        <div>
            {{ $slot }}
        </div>
    </div>
</div>
