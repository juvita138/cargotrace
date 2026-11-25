@extends('layouts.app')

@section('title', 'Notifications - Pastel Theme')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-gradient-to-r from-purple-100/70 via-violet-50/80 to-fuchsia-50/60 p-6 rounded-3xl shadow-sm shadow-purple-900/5 border border-purple-200/70">
        <div>
            <div class="flex items-center space-x-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                <span class="text-[10px] font-bold text-purple-700 uppercase tracking-widest">Alerts Inbox</span>
            </div>
            <h1 class="text-2xl font-black text-purple-950 tracking-tight mt-1">System Notifications</h1>
            <p class="text-xs text-purple-800/70 mt-0.5">Real-time alerts regarding status modifications, route deviations, and delay exceptions.</p>
        </div>
        <form method="POST" action="{{ route('notifications.markAllRead') }}">
            @csrf
            <button type="submit" class="px-4 py-2 text-xs font-bold rounded-xl bg-white hover:bg-purple-50 text-purple-800 border border-purple-200/80 shadow-sm transition">
                Mark All as Read
            </button>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 overflow-hidden divide-y divide-purple-50">
        @forelse($notifications as $notif)
        <div class="p-4 sm:p-5 flex items-start space-x-4 hover:bg-purple-50/30 transition {{ !$notif->is_read ? 'bg-purple-50/50' : '' }}">
            <div class="mt-0.5 w-9 h-9 rounded-2xl flex items-center justify-center flex-shrink-0 text-white font-black text-xs shadow-sm
                {{ $notif->type === 'EXCEPTION_RAISED' ? 'bg-rose-400' : ($notif->type === 'DELAY_ALERT' ? 'bg-amber-400' : 'bg-purple-500') }}">
                @if($notif->type === 'EXCEPTION_RAISED' || $notif->type === 'DELAY_ALERT')
                !
                @else
                &#10003;
                @endif
            </div>

            <div class="flex-grow space-y-1">
                <div class="flex items-center justify-between">
                    <h2 class="text-xs font-bold text-purple-950">{{ $notif->title }}</h2>
                    <span class="text-[10px] text-purple-400 font-medium">{{ $notif->created_at?->diffForHumans() }}</span>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">{{ $notif->message }}</p>

                @if($notif->link)
                <div class="pt-1">
                    <a href="{{ route('notifications.read', $notif->id) }}" class="text-xs font-bold text-purple-700 hover:text-purple-950 hover:underline">
                        View Consignment Details &rarr;
                    </a>
                </div>
                @endif
            </div>

            @if(!$notif->is_read)
            <div class="w-2.5 h-2.5 rounded-full bg-purple-500 flex-shrink-0 mt-2 shadow-sm" title="Unread"></div>
            @endif
        </div>
        @empty
        <div class="p-12 text-center text-xs text-purple-400">
            No notifications available.
        </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
    <div class="p-4 bg-white rounded-3xl border border-purple-100 shadow-sm">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
