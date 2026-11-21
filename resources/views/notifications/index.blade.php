@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">System Alerts &amp; Notifications</h1>
            <p class="text-xs text-slate-500 mt-0.5">Real-time alerts regarding status modifications, route deviations, and delay exceptions.</p>
        </div>
        <form method="POST" action="{{ route('notifications.markAllRead') }}">
            @csrf
            <button type="submit" class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                Mark All as Read
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden divide-y divide-slate-100">
        @forelse($notifications as $notif)
        <div class="p-4 sm:p-5 flex items-start space-x-4 hover:bg-slate-50 transition {{ !$notif->is_read ? 'bg-blue-50/40' : '' }}">
            <div class="mt-0.5 w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-white font-bold text-xs
                {{ $notif->type === 'EXCEPTION_RAISED' ? 'bg-red-500' : ($notif->type === 'DELAY_ALERT' ? 'bg-amber-500' : 'bg-blue-500') }}">
                @if($notif->type === 'EXCEPTION_RAISED' || $notif->type === 'DELAY_ALERT')
                !
                @else
                i
                @endif
            </div>

            <div class="flex-grow space-y-1">
                <div class="flex items-center justify-between">
                    <h2 class="text-xs font-bold text-slate-900">{{ $notif->title }}</h2>
                    <span class="text-[10px] text-slate-400">{{ $notif->created_at?->diffForHumans() }}</span>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">{{ $notif->message }}</p>

                @if($notif->link)
                <div class="pt-1">
                    <a href="{{ route('notifications.read', $notif->id) }}" class="text-xs font-semibold text-blue-600 hover:underline">
                        View Shipment Details &rarr;
                    </a>
                </div>
                @endif
            </div>

            @if(!$notif->is_read)
            <div class="w-2 h-2 rounded-full bg-blue-600 flex-shrink-0 mt-2" title="Unread"></div>
            @endif
        </div>
        @empty
        <div class="p-12 text-center text-sm text-slate-400">
            No notifications available.
        </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
    <div class="p-4 bg-white rounded-2xl border border-slate-200 shadow-sm">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
