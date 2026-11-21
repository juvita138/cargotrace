@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">System Security &amp; Audit Trail</h1>
            <p class="text-sm text-slate-500 mt-1">Immutable traceability log recording actor identities, status transitions, IP origins, and state mutations.</p>
        </div>
        <div class="text-xs font-semibold px-3 py-1.5 rounded-full bg-purple-100 text-purple-800 border border-purple-200">
            Administrator Eyes Only
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('audit_logs.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search actor, entity, IP address..."
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <select name="action" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Actions</option>
                    @foreach(['CREATE', 'UPDATE', 'DELETE', 'STATUS_TRANSITION', 'TRACKING_ADDED', 'EXCEPTION_RAISED', 'EXCEPTION_RESOLVED', 'LOGIN', 'WEB_LOGIN'] as $act)
                    <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ $act }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit" class="w-full py-2 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition">
                    Filter Logs
                </button>
                <a href="{{ route('audit_logs.index') }}" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-medium transition text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Audit Logs Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 uppercase tracking-wider border-b border-slate-200">
                        <th class="py-3 px-4 font-semibold">Timestamp</th>
                        <th class="py-3 px-4 font-semibold">Actor / User</th>
                        <th class="py-3 px-4 font-semibold">Action</th>
                        <th class="py-3 px-4 font-semibold">Entity Type</th>
                        <th class="py-3 px-4 font-semibold">Entity ID</th>
                        <th class="py-3 px-4 font-semibold">Client IP</th>
                        <th class="py-3 px-4 font-semibold">Mutation Payload</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-mono">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                            {{ $log->created_at?->format('Y-m-d H:i:s') }}
                        </td>
                        <td class="py-3 px-4 font-sans font-semibold text-slate-900 whitespace-nowrap">
                            {{ $log->user_name ?? ($log->user?->name ?? 'System Process') }}
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            @php
                                $badgeColor = match($log->action) {
                                    'CREATE' => 'bg-emerald-100 text-emerald-800',
                                    'STATUS_TRANSITION' => 'bg-blue-100 text-blue-800',
                                    'TRACKING_ADDED' => 'bg-indigo-100 text-indigo-800',
                                    'EXCEPTION_RAISED' => 'bg-red-100 text-red-800',
                                    'EXCEPTION_RESOLVED' => 'bg-teal-100 text-teal-800',
                                    'DELETE' => 'bg-rose-100 text-rose-800',
                                    default => 'bg-slate-100 text-slate-800',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider font-sans {{ $badgeColor }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-slate-700 whitespace-nowrap">
                            {{ class_basename($log->auditable_type) }}
                        </td>
                        <td class="py-3 px-4 text-slate-500">
                            #{{ $log->auditable_id ?? '-' }}
                        </td>
                        <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                            {{ $log->ip_address ?? '127.0.0.1' }}
                        </td>
                        <td class="py-3 px-4 text-slate-600 max-w-xs truncate" title="{{ json_encode($log->new_values ?? $log->old_values) }}">
                            {{ json_encode($log->new_values ?? $log->old_values) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400 font-sans text-sm">
                            No audit log events match the query criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
