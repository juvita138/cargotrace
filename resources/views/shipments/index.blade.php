@extends('layouts.app')

@section('title', 'Shipments - Pastel Theme')

@section('content')
<div class="space-y-6">
    <!-- Top Header Pastel -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gradient-to-r from-purple-100/70 via-violet-50/80 to-fuchsia-50/60 p-6 rounded-3xl shadow-sm shadow-purple-900/5 border border-purple-200/70">
        <div>
            <div class="flex items-center space-x-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                <span class="text-[11px] font-bold text-purple-700 uppercase tracking-widest">Consignment Registry</span>
            </div>
            <h1 class="text-2xl font-black text-purple-950 tracking-tight mt-1">Shipment Visibility &amp; Control</h1>
            <p class="text-xs text-purple-800/70 mt-1">
                Centralized registry of global consignments, carrier performance, and real-time transit status.
            </p>
        </div>
        @if(Auth::user()->canManageShipments())
        <div>
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-xl shadow-md shadow-purple-300/40 text-xs font-bold text-white bg-gradient-to-r from-purple-500 via-violet-500 to-indigo-500 hover:from-purple-600 hover:to-indigo-600 transition-all hover:scale-[1.02]">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Register New Shipment
            </a>
        </div>
        @endif
    </div>

    <!-- Filter & Search Toolbar (Pastel Dominan Ungu) -->
    <div class="bg-white p-5 rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5">
        <form method="GET" action="{{ route('shipments.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
            <!-- Search Text -->
            <div class="lg:col-span-2">
                <label class="block text-[10px] font-bold text-purple-800 uppercase tracking-wider mb-1">Search Consignment</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Shipment #, BL ref, cargo..."
                    class="w-full text-xs px-3.5 py-2 border border-purple-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-[10px] font-bold text-purple-800 uppercase tracking-wider mb-1">Lifecycle Status</label>
                <select name="status" class="w-full text-xs px-3.5 py-2 border border-purple-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    <option value="">All Statuses</option>
                    @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'CANCELLED'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Carrier Filter -->
            <div>
                <label class="block text-[10px] font-bold text-purple-800 uppercase tracking-wider mb-1">Carrier</label>
                <select name="carrier_id" class="w-full text-xs px-3.5 py-2 border border-purple-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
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
                <label class="block text-[10px] font-bold text-purple-800 uppercase tracking-wider mb-1">Delay Condition</label>
                <select name="delay_status" class="w-full text-xs px-3.5 py-2 border border-purple-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    <option value="">All</option>
                    <option value="ON_TIME" {{ request('delay_status') === 'ON_TIME' ? 'selected' : '' }}>On Time</option>
                    <option value="DELAYED" {{ request('delay_status') === 'DELAYED' ? 'selected' : '' }}>Delayed</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="flex items-end space-x-2">
                <button type="submit" class="w-full text-xs font-bold py-2 px-3 bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white rounded-xl transition shadow-md shadow-purple-200">
                    Filter
                </button>
                <a href="{{ route('shipments.index') }}" class="py-2 px-3 bg-purple-50 hover:bg-purple-100 text-purple-800 border border-purple-200/80 rounded-xl text-xs font-bold transition text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Shipments Table (Pastel Theme) -->
    <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-purple-50/60 text-purple-900 text-[10px] uppercase tracking-wider border-b border-purple-100">
                        <th class="py-3.5 px-4 font-bold">Shipment No.</th>
                        <th class="py-3.5 px-4 font-bold">Customer</th>
                        <th class="py-3.5 px-4 font-bold">Route &amp; Cargo</th>
                        <th class="py-3.5 px-4 font-bold">Carrier</th>
                        <th class="py-3.5 px-4 font-bold">Status</th>
                        <th class="py-3.5 px-4 font-bold">ETA / Delay</th>
                        <th class="py-3.5 px-4 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-50">
                    @forelse($shipments as $s)
                    <tr class="hover:bg-purple-50/40 transition">
                        <td class="py-3 px-4 font-bold text-purple-950">
                            <a href="{{ route('shipments.show', $s->id) }}" class="text-purple-700 hover:text-purple-900 hover:underline">
                                {{ $s->shipment_number }}
                            </a>
                            @if($s->reference_number)
                            <div class="text-[10px] text-purple-400 font-normal">{{ $s->reference_number }}</div>
                            @endif
                            <div class="mt-1">
                                @if($s->isPaid())
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[9px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    &#10003; Lunas: {{ $s->currency_code }} {{ number_format($s->paid_amount, 2) }}
                                </span>
                                @elseif(Auth::user()->isCustomer())
                                <a href="{{ route('shipments.payment', $s->id) }}" class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[9px] font-bold bg-amber-100/80 text-amber-900 border border-amber-200 hover:bg-amber-200 transition">
                                    Tagihan: Rp {{ number_format($s->total_cost ?: 15000000, 0, ',', '.') }} &rarr;
                                </a>
                                @else
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[9px] font-bold bg-amber-100/80 text-amber-900 border border-amber-200">
                                    Belum dibayar: Rp {{ number_format($s->total_cost ?: 15000000, 0, ',', '.') }}
                                </span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3 px-4 text-slate-700">
                            <div class="font-bold text-purple-900">{{ $s->customer?->name }}</div>
                            <div class="text-[10px] text-purple-400">{{ $s->customer?->company ?? 'Direct Client' }}</div>
                        </td>
                        <td class="py-3 px-4 text-slate-600">
                            <div>
                                <span class="font-bold text-purple-900">{{ $s->origin?->city }}</span>
                                <span class="text-purple-300 mx-1">&rarr;</span>
                                <span class="font-bold text-purple-900">{{ $s->destination?->city }}</span>
                            </div>
                            <div class="text-[10px] text-purple-400 truncate max-w-xs">{{ $s->cargo_type }} ({{ number_format($s->weight_kg) }} kg)</div>
                        </td>
                        <td class="py-3 px-4 text-purple-900 font-bold">
                            {{ $s->carrier?->name }}
                        </td>
                        <td class="py-3 px-4">
                            @php
                                $pastelStatus = [
                                    'CREATED' => 'bg-purple-100/80 text-purple-800 border-purple-200',
                                    'BOOKED' => 'bg-indigo-100/80 text-indigo-800 border-indigo-200',
                                    'PICKED_UP' => 'bg-violet-100/80 text-violet-800 border-violet-200',
                                    'IN_TRANSIT' => 'bg-amber-100/80 text-amber-800 border-amber-200',
                                    'DELIVERED' => 'bg-emerald-100/80 text-emerald-800 border-emerald-200',
                                    'CANCELLED' => 'bg-rose-100/80 text-rose-800 border-rose-200',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $pastelStatus[$s->current_status] ?? 'bg-purple-50 text-purple-800' }}">
                                {{ $s->current_status }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            @if($s->delay_status === 'DELAYED')
                            <div class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100/90 text-rose-800 border border-rose-200">
                                Delayed +{{ $s->delay_hours }}h ({{ $s->delay_severity }})
                            </div>
                            @else
                            <div class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100/90 text-emerald-800 border border-emerald-200">
                                On Time
                            </div>
                            @endif
                            <div class="text-[10px] text-purple-400 mt-0.5">
                                ETA: {{ $s->estimated_arrival?->format('d M Y H:i') }}
                            </div>
                        </td>
                        <td class="py-3 px-4 text-right space-x-2">
                            @if(Auth::user()->isCustomer() && !$s->isPaid())
                            <a href="{{ route('shipments.payment', $s->id) }}" class="inline-flex items-center text-xs font-bold text-emerald-600 hover:text-emerald-800">
                                Bayar
                            </a>
                            @endif
                            <a href="{{ route('shipments.show', $s->id) }}" class="inline-flex items-center text-xs font-bold text-purple-700 hover:text-purple-900">
                                View
                            </a>
                            @if(Auth::user()->canManageShipments())
                            <a href="{{ route('shipments.edit', $s->id) }}" class="inline-flex items-center text-xs font-bold text-violet-600 hover:text-violet-800">
                                Edit
                            </a>
                            @endif
                            @if(Auth::user()->isAdmin())
                            <form action="{{ route('shipments.destroy', $s->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to permanently delete this shipment?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-800">
                                    Delete
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-purple-400 text-xs">
                            No shipments match the applied search filters.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($shipments->hasPages())
        <div class="p-4 border-t border-purple-100 bg-purple-50/20">
            {{ $shipments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
