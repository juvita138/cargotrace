@extends('layouts.app')

@section('title', 'Register New Shipment - Pastel Theme')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center space-x-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                <span class="text-[10px] font-bold text-purple-700 uppercase tracking-widest">New Consignment</span>
            </div>
            <h1 class="text-2xl font-black text-purple-950 tracking-tight mt-1">Register New Consignment</h1>
            <p class="text-xs text-purple-800/70 mt-0.5">Initialize shipping manifest, allocate carrier, and set transit parameters.</p>
        </div>
        <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-purple-700 hover:text-purple-900">
            &larr; Back to Shipments
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 p-6 sm:p-8">
        <form method="POST" action="{{ route('shipments.store') }}" class="space-y-6 text-xs">
            @csrf

            <!-- Section 1: Customer & Carrier -->
            <div class="border-b border-purple-100 pb-5">
                <h2 class="text-xs font-bold text-purple-950 uppercase tracking-wider mb-3">1. Commercial Entities</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Customer / Consignee</label>
                        <select name="user_id" required class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                            <option value="">Select Customer Account</option>
                            @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('user_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->company ?? 'Direct' }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Carrier Forwarder</label>
                        <select name="carrier_id" required class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                            <option value="">Select Transport Carrier</option>
                            @foreach($carriers as $carrier)
                            <option value="{{ $carrier->id }}" {{ old('carrier_id') == $carrier->id ? 'selected' : '' }}>
                                {{ $carrier->name }} ({{ $carrier->mode }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Custom Reference / Bill of Lading</label>
                        <input type="text" name="reference_number" value="{{ old('reference_number') }}" placeholder="e.g. BL-MAEU-982103"
                            class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    </div>

                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Initial Lifecycle Status</label>
                        <select name="current_status" class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                            <option value="CREATED">CREATED</option>
                            <option value="BOOKED">BOOKED</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section 2: Routing & Cargo Specifications -->
            <div class="border-b border-purple-100 pb-5">
                <h2 class="text-xs font-bold text-purple-950 uppercase tracking-wider mb-3">2. Routing &amp; Cargo Specifications</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Origin Port / Terminal</label>
                        <select name="origin_id" required class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                            <option value="">Select Origin Facility</option>
                            @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Destination Port / Hub</label>
                        <select name="destination_id" required class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                            <option value="">Select Destination Facility</option>
                            @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Cargo Classification</label>
                        <input type="text" name="cargo_type" required value="{{ old('cargo_type') }}" placeholder="e.g. Industrial Semiconductor Microcontrollers"
                            class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Gross Weight (kg)</label>
                            <input type="number" step="0.1" name="weight_kg" required value="{{ old('weight_kg', 1200) }}"
                                class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                        </div>
                        <div>
                            <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Volume (CBM)</label>
                            <input type="number" step="0.01" name="volume_cbm" required value="{{ old('volume_cbm', 5.5) }}"
                                class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Schedule & Dates -->
            <div class="border-b border-purple-100 pb-5">
                <h2 class="text-xs font-bold text-purple-950 uppercase tracking-wider mb-3">3. Schedule &amp; Estimated Transit</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Expected Departure Date &amp; Time</label>
                        <input type="datetime-local" name="expected_departure" required value="{{ old('expected_departure', now()->format('Y-m-d\TH:i')) }}"
                            class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    </div>

                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Expected Delivery Date (Contract SLA)</label>
                        <input type="datetime-local" name="expected_arrival" required value="{{ old('expected_arrival', now()->addDays(5)->format('Y-m-d\TH:i')) }}"
                            class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    </div>
                </div>
            </div>

            <!-- Section 4: Operational Remarks -->
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Transit Instructions / Special Handling Notes</label>
                <textarea name="notes" rows="3" placeholder="Handling precautions, temperature requirements, or maritime security directives..."
                    class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('shipments.index') }}" class="px-5 py-2.5 bg-purple-50 hover:bg-purple-100 text-purple-800 rounded-xl font-bold transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white rounded-xl font-bold shadow-md shadow-purple-200 transition">
                    Register Shipment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
