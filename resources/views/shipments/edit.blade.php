@extends('layouts.app')

@section('title', "Edit Shipment #{$shipment->shipment_number}")

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Modify Consignment #{{ $shipment->shipment_number }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Update shipment specifications, status transitions, and arrival estimations.</p>
        </div>
        <a href="{{ route('shipments.show', $shipment->id) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-800">
            &larr; Back to Shipment
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <form method="POST" action="{{ route('shipments.update', $shipment->id) }}" class="space-y-6 text-xs">
            @csrf
            @method('PUT')

            <!-- Section 1: Commercial & Status -->
            <div class="border-b border-slate-100 pb-5">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3">1. Operational Status & References</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Current Lifecycle Status</label>
                        <select name="current_status" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                            @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'CANCELLED'] as $st)
                            <option value="{{ $st }}" {{ old('current_status', $shipment->current_status) === $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Carrier Forwarder</label>
                        <select name="carrier_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                            @foreach($carriers as $carrier)
                            <option value="{{ $carrier->id }}" {{ old('carrier_id', $shipment->carrier_id) == $carrier->id ? 'selected' : '' }}>
                                {{ $carrier->name }} ({{ $carrier->mode }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Custom Reference / Bill of Lading</label>
                        <input type="text" name="reference_number" value="{{ old('reference_number', $shipment->reference_number) }}"
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Cargo Classification</label>
                        <input type="text" name="cargo_type" value="{{ old('cargo_type', $shipment->cargo_type) }}"
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Section 2: Weight & ETA Parameters -->
            <div class="border-b border-slate-100 pb-5">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3">2. Schedule, ETA & Delay Evaluation</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Expected Delivery Date (Contract SLA)</label>
                        <input type="datetime-local" name="expected_arrival"
                            value="{{ old('expected_arrival', $shipment->expected_arrival?->format('Y-m-d\TH:i')) }}"
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Estimated Arrival (ETA - Deterministic Rule Input)</label>
                        <input type="datetime-local" name="estimated_arrival"
                            value="{{ old('estimated_arrival', $shipment->estimated_arrival?->format('Y-m-d\TH:i')) }}"
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Reason for Transit Delay (If Applicable)</label>
                        <input type="text" name="delay_reason" value="{{ old('delay_reason', $shipment->delay_reason) }}" placeholder="e.g. Weather detour in East Pacific corridor"
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Section 3: Notes -->
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Operational Instructions & Remarks</label>
                <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">{{ old('notes', $shipment->notes) }}</textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('shipments.show', $shipment->id) }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold transition">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-md transition">
                    Update Shipment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
