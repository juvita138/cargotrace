@extends('layouts.app')

@section('title', 'Shipments')

@section('content')
<div class="space-y-6">
    <!-- Top Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Shipment Management</h1>
            <p class="text-sm text-slate-500 mt-1">
                Centralized registry of global consignments, carrier performance, and real-time transit status.
            </p>
        </div>
        @if(Auth::user()->canManageShipments())
        <div>
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Register New Shipment
            </a>
        </div>
        @endif
    </div>

    <!-- Filter & Search Toolbar (Slide 10) -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('shipments.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
            <!-- Search Text -->
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Search Consignment</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Shipment #, BL ref, cargo..."
                    class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Lifecycle Status</label>
                <select name="status" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Statuses</option>
                    @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'CANCELLED'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Carrier Filter -->
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Carrier</label>
                <select name="carrier_id" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Carriers</option>
                    @foreach($carriers as $carrier)
                    <option value="{{ $carrier->id }}" {{ request('carrier_id') == $carrier->id ? 'selected' : '' }}>
                        {{ $carrier->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Delay Status -->
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Delay Condition</label>
                <select name="delay_status" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All</option>
                    <option value="ON_TIME" {{ request('delay_status') === 'ON_TIME' ? 'selected' : '' }}>On Time</option>
                    <option value="DELAYED" {{ request('delay_status') === 'DELAYED' ? 'selected' : '' }}>Delayed</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="flex items-end space-x-2">
                <button type="submit" class="w-full text-xs font-semibold py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition shadow-sm">
                    Filter
                </button>
                <a href="{{ route('shipments.index') }}" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-medium transition text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Shipments Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
                        <th class="py-3.5 px-4 font-semibold">Shipment No.</th>
                        <th class="py-3.5 px-4 font-semibold">Customer</th>
                        <th class="py-3.5 px-4 font-semibold">Route & Cargo</th>
                        <th class="py-3.5 px-4 font-semibold">Carrier</th>
                        <th class="py-3.5 px-4 font-semibold">Status</th>
                        <th class="py-3.5 px-4 font-semibold">ETA / Delay</th>
                        <th class="py-3.5 px-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($shipments as $s)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-3 px-4 font-semibold text-slate-900">
                            <a href="{{ route('shipments.show', $s->id) }}" class="text-blue-600 hover:underline">
                                {{ $s->shipment_number }}
                            </a>
                            @if($s->reference_number)
                            <div class="text-xs text-slate-400 font-normal">{{ $s->reference_number }}</div>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-700">
                            <div class="font-medium text-slate-800">{{ $s->customer?->name }}</div>
                            <div class="text-[11px] text-slate-400">{{ $s->customer?->company ?? 'Direct Client' }}</div>
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-600">
                            <div>
                                <span class="font-medium text-slate-800">{{ $s->origin?->city }}</span>
                                <span class="text-slate-400 mx-1">&rarr;</span>
                                <span class="font-medium text-slate-800">{{ $s->destination?->city }}</span>
                            </div>
                            <div class="text-[11px] text-slate-400 truncate max-w-xs">{{ $s->cargo_type }} ({{ number_format($s->weight_kg) }} kg)</div>
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-700 font-medium">
                            {{ $s->carrier?->name }}
                        </td>
                        <td class="py-3 px-4">
                            @php
                                $statusColors = [
                                    'CREATED' => 'bg-slate-100 text-slate-700 border-slate-200',
                                    'BOOKED' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'PICKED_UP' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    'IN_TRANSIT' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'DELIVERED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'CANCELLED' => 'bg-red-50 text-red-700 border-red-200',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold border {{ $statusColors[$s->current_status] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $s->current_status }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            @if($s->delay_status === 'DELAYED')
                            <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                Delayed +{{ $s->delay_hours }}h ({{ $s->delay_severity }})
                            </div>
                            @else
                            <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                On Time
                            </div>
                            @endif
                            <div class="text-[11px] text-slate-400 mt-0.5">
                                ETA: {{ $s->estimated_arrival?->format('d M Y H:i') }}
                            </div>
                        </td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('shipments.show', $s->id) }}" class="inline-flex items-center text-xs font-semibold text-blue-600 hover:text-blue-800">
                                View
                            </a>
                            @if(Auth::user()->canManageShipments())
                            <a href="{{ route('shipments.edit', $s->id) }}" class="inline-flex items-center text-xs font-semibold text-slate-600 hover:text-slate-800">
                                Edit
                            </a>
                            @endif
                            @if(Auth::user()->isAdmin())
                            <form action="{{ route('shipments.destroy', $s->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to permanently delete this shipment?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800">
                                    Delete
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 text-sm">
                            No shipments match the applied search filters.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($shipments->hasPages())
        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $shipments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
