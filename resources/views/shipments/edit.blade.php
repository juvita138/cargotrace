@extends('layouts.app')

@section('title', "Edit Shipment #{$shipment->shipment_number} - Pastel Theme")

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center space-x-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-violet-500"></span>
                <span class="text-[10px] font-bold text-violet-700 uppercase tracking-widest">Update Parameters</span>
            </div>
            <h1 class="text-2xl font-black text-purple-950 tracking-tight mt-1">Modify Consignment #{{ $shipment->shipment_number }}</h1>
            <p class="text-xs text-purple-800/70 mt-0.5">Update shipment specifications, status transitions, and arrival estimations.</p>
        </div>
        <a href="{{ route('shipments.show', $shipment->id) }}" class="text-xs font-bold text-purple-700 hover:text-purple-900">
            &larr; Back to Shipment
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 p-6 sm:p-8">
        <form method="POST" action="{{ route('shipments.update', $shipment->id) }}" class="space-y-6 text-xs">
            @csrf
            @method('PUT')

            <!-- Section 1: Commercial & Status -->
            <div class="border-b border-purple-100 pb-5">
                <h2 class="text-xs font-bold text-purple-950 uppercase tracking-wider mb-3">1. Operational Status &amp; References</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Current Lifecycle Status</label>
                        <select name="current_status" class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                            @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'CANCELLED'] as $st)
                            <option value="{{ $st }}" {{ old('current_status', $shipment->current_status) === $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Carrier Forwarder</label>
                        <select name="carrier_id" class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                            @foreach($carriers as $carrier)
                            <option value="{{ $carrier->id }}" {{ old('carrier_id', $shipment->carrier_id) == $carrier->id ? 'selected' : '' }}>
                                {{ $carrier->name }} ({{ $carrier->mode }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Custom Reference / Bill of Lading</label>
                        <input type="text" name="reference_number" value="{{ old('reference_number', $shipment->reference_number) }}"
                            class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    </div>

                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Cargo Classification</label>
                        <input type="text" name="cargo_type" value="{{ old('cargo_type', $shipment->cargo_type) }}"
                            class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    </div>
                </div>
            </div>

            <!-- Section 2: Weight & ETA Parameters -->
            <div class="border-b border-purple-100 pb-5">
                <h2 class="text-xs font-bold text-purple-950 uppercase tracking-wider mb-3">2. Schedule, ETA &amp; Delay Evaluation</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Expected Delivery Date (Contract SLA)</label>
                        <input type="datetime-local" name="expected_arrival"
                            value="{{ old('expected_arrival', $shipment->expected_arrival?->format('Y-m-d\TH:i')) }}"
                            class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    </div>

                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Estimated Arrival (ETA - Deterministic Rule Input)</label>
                        <input type="datetime-local" name="estimated_arrival"
                            value="{{ old('estimated_arrival', $shipment->estimated_arrival?->format('Y-m-d\TH:i')) }}"
                            class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Reason for Transit Delay (If Applicable)</label>
                        <input type="text" name="delay_reason" value="{{ old('delay_reason', $shipment->delay_reason) }}" placeholder="e.g. Weather detour in East Pacific corridor"
                            class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    </div>
                </div>
            </div>

            <!-- Section 3: Notes -->
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Operational Instructions &amp; Remarks</label>
                <textarea name="notes" rows="3" class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">{{ old('notes', $shipment->notes) }}</textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('shipments.show', $shipment->id) }}" class="px-5 py-2.5 bg-purple-50 hover:bg-purple-100 text-purple-800 rounded-xl font-bold transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white rounded-xl font-bold shadow-md shadow-purple-200 transition">
                    Update Shipment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
