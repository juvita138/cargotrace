@extends('layouts.app')

@section('title', 'Audit Logs - Pastel Theme')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gradient-to-r from-purple-100/70 via-violet-50/80 to-fuchsia-50/60 p-6 rounded-3xl shadow-sm shadow-purple-900/5 border border-purple-200/70">
        <div>
            <div class="flex items-center space-x-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                <span class="text-[10px] font-bold text-purple-700 uppercase tracking-widest">Traceability Ledger</span>
            </div>
            <h1 class="text-2xl font-black text-purple-950 tracking-tight mt-1">System Security &amp; Audit Trail</h1>
            <p class="text-xs text-purple-800/70 mt-1">Immutable traceability log recording actor identities, status transitions, IP origins, and state mutations.</p>
        </div>
        <div class="text-xs font-bold px-3 py-1.5 rounded-full bg-purple-200/80 text-purple-900 border border-purple-300/80">
            Administrator Eyes Only
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5">
        <form method="GET" action="{{ route('audit_logs.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search actor, entity, IP address..."
                    class="w-full px-3.5 py-2 border border-purple-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
            </div>
            <div>
                <select name="action" class="w-full px-3.5 py-2 border border-purple-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    <option value="">All Actions</option>
                    @foreach(['CREATE', 'UPDATE', 'DELETE', 'STATUS_TRANSITION', 'TRACKING_ADDED', 'EXCEPTION_RAISED', 'EXCEPTION_RESOLVED', 'LOGIN', 'WEB_LOGIN'] as $act)
                    <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ $act }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit" class="w-full py-2 px-4 bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white rounded-xl font-bold shadow-md shadow-purple-200 transition">
                    Filter Logs
                </button>
                <a href="{{ route('audit_logs.index') }}" class="py-2 px-3 bg-purple-50 hover:bg-purple-100 text-purple-800 border border-purple-200/80 rounded-xl font-bold transition text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Audit Logs Table -->
    <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-purple-50/60 text-purple-900 uppercase tracking-wider border-b border-purple-100 text-[10px]">
                        <th class="py-3 px-4 font-bold">Timestamp</th>
                        <th class="py-3 px-4 font-bold">Actor / User</th>
                        <th class="py-3 px-4 font-bold">Action</th>
                        <th class="py-3 px-4 font-bold">Entity Type</th>
                        <th class="py-3 px-4 font-bold">Entity ID</th>
                        <th class="py-3 px-4 font-bold">Client IP</th>
                        <th class="py-3 px-4 font-bold">Mutation Payload</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-50 font-mono">
                    @forelse($logs as $log)
                    <tr class="hover:bg-purple-50/30 transition">
                        <td class="py-3 px-4 text-purple-700/70 whitespace-nowrap">
                            {{ $log->created_at?->format('Y-m-d H:i:s') }}
                        </td>
                        <td class="py-3 px-4 font-sans font-bold text-purple-950 whitespace-nowrap">
                            {{ $log->user_name ?? ($log->user?->name ?? 'System Process') }}
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            @php
                                $badgeColor = match($log->action) {
                                    'CREATE' => 'bg-emerald-100/90 text-emerald-800 border border-emerald-200',
                                    'STATUS_TRANSITION' => 'bg-purple-100/90 text-purple-800 border border-purple-200',
                                    'TRACKING_ADDED' => 'bg-violet-100/90 text-violet-800 border border-violet-200',
                                    'EXCEPTION_RAISED' => 'bg-rose-100/90 text-rose-800 border border-rose-200',
                                    'EXCEPTION_RESOLVED' => 'bg-teal-100/90 text-teal-800 border border-teal-200',
                                    'DELETE' => 'bg-pink-100/90 text-pink-800 border border-pink-200',
                                    default => 'bg-purple-50 text-purple-800 border border-purple-200',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider font-sans {{ $badgeColor }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-purple-900 font-bold whitespace-nowrap">
                            {{ class_basename($log->auditable_type) }}
                        </td>
                        <td class="py-3 px-4 text-purple-600">
                            #{{ $log->auditable_id ?? '-' }}
                        </td>
                        <td class="py-3 px-4 text-purple-600 whitespace-nowrap">
                            {{ $log->ip_address ?? '127.0.0.1' }}
                        </td>
                        <td class="py-3 px-4 text-purple-700 max-w-xs truncate" title="{{ json_encode($log->new_values ?? $log->old_values) }}">
                            {{ json_encode($log->new_values ?? $log->old_values) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-purple-400 font-sans text-xs">
                            No audit log events match the query criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="p-4 border-t border-purple-100 bg-purple-50/20">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
