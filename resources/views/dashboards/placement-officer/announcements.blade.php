@extends('layouts.app')

@section('title', 'Announcements')
@section('page-title', 'Placement Announcements & Notices')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-bold text-slate-900 mb-4">Publish Placement Announcement</h2>
        <form method="POST" action="{{ route('placement.announcements.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Announcement Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Pre-Placement Talk by TechCorp"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Target Audience *</label>
                    <select name="audience" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="all">All Students &amp; Recruiters</option>
                        <option value="students">All Students</option>
                        <option value="eligible_students">Eligible Students Only</option>
                        <option value="recruiters">Recruiters Only</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Link to Placement Drive (Optional)</label>
                <select name="placement_drive_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">None</option>
                    @foreach($drives as $drive)
                        <option value="{{ $drive->id }}">{{ $drive->title }} ({{ $drive->drive_date->format('d M Y') }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Message *</label>
                <textarea name="message" rows="3" required placeholder="Write notice details..."
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm"></textarea>
            </div>
            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox" name="is_pinned" value="1" class="rounded border-slate-300 text-blue-600">
                    <span>Pin announcement at top</span>
                </label>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
                    Publish &amp; Notify
                </button>
            </div>
        </form>
    </div>

    <div class="space-y-3">
        @forelse($announcements as $item)
            <div class="bg-white rounded-xl border border-slate-200 p-5 flex items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="text-base font-bold text-slate-900">{{ $item->title }}</h3>
                        <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[11px] font-semibold">{{ ucwords(str_replace('_', ' ', $item->audience)) }}</span>
                        @if($item->is_pinned)
                            <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 text-[11px] font-semibold">Pinned</span>
                        @endif
                    </div>
                    <p class="text-sm text-slate-600 mt-1 whitespace-pre-line">{{ $item->message }}</p>
                    <p class="text-xs text-slate-400 mt-2">By {{ $item->creator->name }} &bull; {{ $item->published_at?->format('d M Y, h:i A') }}</p>
                </div>
                <form method="POST" action="{{ route('placement.announcements.destroy', $item) }}" onsubmit="return confirm('Delete announcement?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Delete</button>
                </form>
            </div>
        @empty
            <x-empty-state title="No announcements yet" description="Publish your first placement notice above." />
        @endforelse
        <div>{{ $announcements->links() }}</div>
    </div>
</div>
@endsection
