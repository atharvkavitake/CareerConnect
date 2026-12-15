@extends('layouts.app')

@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Your Notifications</h2>
            <p class="text-sm text-slate-500">Unread: <span class="font-semibold text-blue-600">{{ $unreadCount }}</span></p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('notifications.index') }}" class="px-3.5 py-2 text-xs font-semibold rounded-lg border {{ request('filter') !== 'unread' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200' }}">All</a>
            <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="px-3.5 py-2 text-xs font-semibold rounded-lg border {{ request('filter') === 'unread' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200' }}">Unread</a>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.mark-all') }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-slate-900 text-white hover:bg-slate-800 cursor-pointer">Mark All as Read</button>
                </form>
            @endif
        </div>
    </div>

    @if($notifications->isEmpty())
        <x-empty-state title="No notifications" description="Updates on applications, interviews, offers, and placement drives will appear here." />
    @else
        <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden">
            @foreach($notifications as $notification)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ $notification->read_at ? '' : 'bg-blue-50/40' }}">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            @if(!$notification->read_at)
                                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            @endif
                            <h3 class="text-sm font-bold text-slate-900">{{ $notification->data['title'] ?? 'Notification' }}</h3>
                            <span class="text-[11px] px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-medium">{{ ucfirst($notification->data['category'] ?? 'general') }}</span>
                        </div>
                        <p class="text-sm text-slate-600">{{ $notification->data['message'] ?? '' }}</p>
                        <p class="text-xs text-slate-400">{{ $notification->created_at->format('d M Y, h:i A') }} ({{ $notification->created_at->diffForHumans() }})</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        @if(!empty($notification->data['action_url']))
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                @csrf
                                <input type="hidden" name="redirect" value="1">
                                <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-blue-600 text-white hover:bg-blue-700 cursor-pointer">View</button>
                            </form>
                        @endif
                        @if(!$notification->read_at)
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer">Mark Read</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
