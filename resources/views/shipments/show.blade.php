@extends('layouts.app')

@section('title', "Shipment #{$shipment->shipment_number}")

@section('content')
<div class="space-y-6">
    <!-- Top Details Banner -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-3">
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        Shipment #{{ $shipment->shipment_number }}
                    </h1>
                    @php
                        $statusBadge = [
                            'CREATED' => 'bg-slate-100 text-slate-700 border-slate-200',
                            'BOOKED' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'PICKED_UP' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                            'IN_TRANSIT' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'DELIVERED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'CANCELLED' => 'bg-red-50 text-red-700 border-red-200',
                        ];
                    @endphp
                    <span class="px-2.5 py-1 text-xs font-bold rounded-full border {{ $statusBadge[$shipment->current_status] ?? 'bg-slate-100 text-slate-700' }}">
                        {{ $shipment->current_status }}
                    </span>
                    @if($shipment->delay_status === 'DELAYED')
                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800 border border-red-200 flex items-center">
                        <svg class="w-3 h-3 mr-1 text-red-600 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        DELAYED (+{{ $shipment->delay_hours }}h &bull; {{ $shipment->delay_severity }})
                    </span>
                    @else
                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                        ON TIME
                    </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Bill of Lading: <span class="font-medium text-slate-700">{{ $shipment->reference_number ?? 'N/A' }}</span> &bull;
                    Customer: <span class="font-medium text-slate-700">{{ $shipment->customer?->name }} ({{ $shipment->customer?->company ?? 'Individual' }})</span> &bull;
                    Carrier: <span class="font-medium text-slate-700">{{ $shipment->carrier?->name }}</span>
                </p>
            </div>

            <!-- Action Controls (Operators / Admins) -->
            @if(Auth::user()->canManageShipments())
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="document.getElementById('trackingModal').classList.remove('hidden')"
                    class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition">
                    + Add Checkpoint
                </button>
                <button type="button" onclick="document.getElementById('exceptionModal').classList.remove('hidden')"
                    class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-red-600 hover:bg-red-700 text-white shadow-sm transition">
                    ! Report Exception
                </button>
                <a href="{{ route('shipments.edit', $shipment->id) }}"
                    class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                    Edit Consignment
                </a>
            </div>
            @endif
        </div>

        <!-- Progress Steps (Slide 06) -->
        <div class="mt-6 pt-6 border-t border-slate-100">
            @php
                $stages = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];
                $currentIndex = array_search($shipment->current_status, $stages);
                if ($currentIndex === false) $currentIndex = 0;
            @endphp
            <div class="relative flex items-center justify-between">
                <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-slate-200 w-full z-0"></div>
                <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-blue-600 z-0 transition-all duration-500" style="width: {{ ($currentIndex / (count($stages) - 1)) * 100 }}%"></div>

                @foreach($stages as $idx => $st)
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all shadow-sm
                        {{ $idx < $currentIndex ? 'bg-blue-600 text-white' : ($idx === $currentIndex ? 'bg-blue-600 text-white ring-4 ring-blue-100' : 'bg-white border-2 border-slate-300 text-slate-400') }}">
                        @if($idx < $currentIndex)
                        &#10003;
                        @else
                        {{ $idx + 1 }}
                        @endif
                    </div>
                    <span class="mt-1.5 text-[11px] font-semibold tracking-tight {{ $idx <= $currentIndex ? 'text-slate-800' : 'text-slate-400' }}">
                        {{ $st }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Main Grid: Left (Map & Items), Right (Timeline, Exceptions, Live Weather) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left 2 Columns: Map & Consignment Items -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Interactive Leaflet Map (Slide 09) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Geographical Route & Real-Time Tracking</h2>
                        <p class="text-xs text-slate-500">Live coordinates via Leaflet.js &amp; OpenStreetMap</p>
                    </div>
                    <div class="text-xs font-semibold text-slate-600 flex items-center space-x-2">
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span>Origin</span>
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-blue-500 ml-2"></span>
                        <span>Checkpoint</span>
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-red-500 ml-2"></span>
                        <span>Destination</span>
                    </div>
                </div>
                <div id="shipmentMap" class="h-96 w-full z-0"></div>
                <div class="px-6 py-2 bg-slate-50 border-t border-slate-200 text-[11px] text-slate-500 flex justify-between">
                    <span>Route: <strong>{{ $shipment->origin?->name }}</strong> &rarr; <strong>{{ $shipment->destination?->name }}</strong></span>
                    <span>&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" class="hover:underline">OpenStreetMap contributors</a></span>
                </div>
            </div>

            <!-- Cargo Consignment Items Table (Slide 11) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Manifest Item Details</h2>
                        <p class="text-xs text-slate-500">Declared items, tariff codes, and commercial packaging</p>
                    </div>
                    <div class="text-xs font-bold text-slate-700">
                        Total Weight: {{ number_format($shipment->weight_kg) }} kg &bull; Volume: {{ number_format($shipment->volume_cbm, 2) }} CBM
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-100 text-slate-600 uppercase tracking-wider border-b border-slate-200">
                                <th class="py-2.5 px-4 font-semibold">Description</th>
                                <th class="py-2.5 px-4 font-semibold">Quantity / Unit</th>
                                <th class="py-2.5 px-4 font-semibold">Weight</th>
                                <th class="py-2.5 px-4 font-semibold">Dimensions</th>
                                <th class="py-2.5 px-4 font-semibold">HS Code</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($shipment->items as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 font-medium text-slate-900">{{ $item->description }}</td>
                                <td class="py-3 px-4 text-slate-600">{{ $item->quantity }} {{ $item->unit }}</td>
                                <td class="py-3 px-4 text-slate-600">{{ number_format($item->weight_kg) }} kg</td>
                                <td class="py-3 px-4 text-slate-600">{{ $item->dimensions ?? 'N/A' }}</td>
                                <td class="py-3 px-4 font-mono text-slate-500">{{ $item->hs_code ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-400">
                                    No detailed items logged in manifest.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Consignment Metadata Grid -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                <div>
                    <span class="text-slate-400 uppercase tracking-wider block font-semibold text-[10px]">Expected Departure</span>
                    <span class="font-bold text-slate-800 text-sm mt-0.5 block">{{ $shipment->expected_departure?->format('d M Y H:i') }}</span>
                    <span class="text-slate-500 text-[11px]">Actual: {{ $shipment->actual_departure ? $shipment->actual_departure->format('d M Y H:i') : 'Pending' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 uppercase tracking-wider block font-semibold text-[10px]">Expected Delivery</span>
                    <span class="font-bold text-slate-800 text-sm mt-0.5 block">{{ $shipment->expected_arrival?->format('d M Y H:i') }}</span>
                    <span class="text-slate-500 text-[11px]">Contract SLA</span>
                </div>
                <div>
                    <span class="text-slate-400 uppercase tracking-wider block font-semibold text-[10px]">Estimated Arrival (ETA)</span>
                    <span class="font-bold text-slate-800 text-sm mt-0.5 block {{ $shipment->delay_status === 'DELAYED' ? 'text-red-600' : 'text-emerald-600' }}">
                        {{ $shipment->estimated_arrival?->format('d M Y H:i') }}
                    </span>
                    <span class="text-[11px] {{ $shipment->delay_status === 'DELAYED' ? 'text-red-500 font-semibold' : 'text-slate-500' }}">
                        {{ $shipment->delay_status === 'DELAYED' ? "+{$shipment->delay_hours} hrs delay ({$shipment->delay_severity})" : 'On Schedule' }}
                    </span>
                </div>
                <div>
                    <span class="text-slate-400 uppercase tracking-wider block font-semibold text-[10px]">Actual Delivery</span>
                    <span class="font-bold text-slate-800 text-sm mt-0.5 block">
                        {{ $shipment->actual_arrival ? $shipment->actual_arrival->format('d M Y H:i') : '-' }}
                    </span>
                    <span class="text-slate-500 text-[11px]">
                        {{ $shipment->actual_arrival ? 'Delivered & Signed' : 'In Transit' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Right 1 Column: Live Weather & Timeline & Exceptions -->
        <div class="space-y-6">

            <!-- Live Weather Integration Widget (Slide 09) -->
            @if($weather)
            <div class="bg-gradient-to-br from-blue-900 to-indigo-900 text-white rounded-2xl shadow-sm p-5 border border-blue-800">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-blue-300">Live External Weather API</span>
                        <h2 class="text-sm font-bold text-white leading-tight mt-0.5">{{ $weather['location_name'] ?? 'Transit Location' }}</h2>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-black text-white">{{ $weather['temperature'] ?? '--' }}&deg;C</span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-blue-800/80 flex items-center justify-between text-xs text-blue-200">
                    <div>
                        <span class="block font-semibold text-white">{{ $weather['condition'] }}</span>
                        <span class="text-[10px] text-blue-300">Wind: {{ $weather['windspeed'] }} km/h</span>
                    </div>
                    <div class="text-right text-[10px] text-blue-300">
                        {{ $weather['source'] }}
                    </div>
                </div>
            </div>
            @endif

            <!-- Exceptions Management Box (Slide 08) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                    <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Operational Exceptions</h2>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $shipment->openExceptions->count() > 0 ? 'bg-red-100 text-red-800' : 'bg-emerald-100 text-emerald-800' }}">
                        {{ $shipment->openExceptions->count() }} Open
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($shipment->exceptions as $ex)
                    <div class="p-3 rounded-xl border {{ $ex->status === 'RESOLVED' ? 'border-emerald-200 bg-emerald-50/50' : 'border-red-200 bg-red-50/50' }} space-y-1.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold {{ $ex->status === 'RESOLVED' ? 'text-emerald-700' : 'text-red-700' }}">
                                {{ $ex->exception_type }}
                            </span>
                            <span class="text-[10px] font-bold uppercase px-1.5 py-0.5 rounded {{ $ex->status === 'RESOLVED' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $ex->status }}
                            </span>
                        </div>
                        <div class="font-semibold text-slate-800">{{ $ex->title }}</div>
                        <p class="text-slate-600 text-[11px]">{{ $ex->description }}</p>

                        @if($ex->status === 'RESOLVED')
                        <div class="text-[11px] text-emerald-700 bg-emerald-100/60 p-2 rounded-lg">
                            <strong>Resolved Note:</strong> {{ $ex->resolution_notes }}
                        </div>
                        @elseif(Auth::user()->canManageShipments())
                        <div class="pt-1">
                            <button type="button" onclick="openResolveModal({{ $ex->id }}, '{{ addslashes($ex->title) }}')"
                                class="text-[11px] font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                                Mark as Resolved &rarr;
                            </button>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="py-4 text-center text-xs text-slate-400">
                        No exceptions recorded for this consignment.
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Chronological Tracking Timeline (Slide 07) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                    <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Tracking Timeline (Chronological)</h2>
                    <span class="text-[11px] font-medium text-slate-500">{{ $shipment->trackingEvents->count() }} checkpoints</span>
                </div>

                <div class="relative pl-6 space-y-6 before:content-[''] before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @forelse($shipment->trackingEvents as $ev)
                    <div class="relative text-xs">
                        <!-- Icon Dot -->
                        <div class="absolute -left-6 top-0.5 w-5 h-5 rounded-full flex items-center justify-center font-bold text-[10px] text-white shadow-sm
                            {{ $ev->is_exception ? 'bg-red-600 ring-2 ring-red-200' : ($ev->status === 'DELIVERED' ? 'bg-emerald-600 ring-2 ring-emerald-200' : 'bg-blue-600') }}">
                            @if($ev->is_exception)
                            !
                            @elseif($ev->status === 'DELIVERED')
                            &#10003;
                            @else
                            &bull;
                            @endif
                        </div>

                        <div class="flex items-baseline justify-between">
                            <span class="font-bold text-slate-900 {{ $ev->is_exception ? 'text-red-700' : '' }}">
                                {{ $ev->status }}
                            </span>
                            <span class="text-[10px] text-slate-400">
                                {{ $ev->event_time?->format('d M, H:i') }}
                            </span>
                        </div>
                        <div class="text-[11px] font-semibold text-slate-700 mt-0.5">
                            {{ $ev->location_name }}
                        </div>
                        <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">
                            {{ $ev->description }}
                        </p>
                        @if($ev->latitude && $ev->longitude)
                        <div class="text-[10px] text-slate-400 font-mono mt-0.5">
                            Geo: {{ number_format($ev->latitude, 4) }}, {{ number_format($ev->longitude, 4) }}
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="text-xs text-slate-400 py-4">No tracking checkpoints recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 1: Add Tracking Event Checkpoint (Slide 07) -->
<div id="trackingModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-900">Add Tracking Checkpoint</h3>
            <button type="button" onclick="document.getElementById('trackingModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form method="POST" action="{{ route('shipments.tracking.store', $shipment->id) }}" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Milestone Status</label>
                <select name="status" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                    <option value="IN_TRANSIT">IN_TRANSIT</option>
                    <option value="CUSTOMS_INSPECTION">CUSTOMS_INSPECTION</option>
                    <option value="ARRIVED_AT_HUB">ARRIVED_AT_HUB</option>
                    <option value="OUT_FOR_DELIVERY">OUT_FOR_DELIVERY</option>
                    <option value="DELIVERED">DELIVERED</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Location Name</label>
                <input type="text" name="location_name" required placeholder="e.g. Suez Canal Transit Control Point"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Latitude</label>
                    <input type="number" step="0.0001" name="latitude" placeholder="e.g. 29.9765"
                        class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Longitude</label>
                    <input type="number" step="0.0001" name="longitude" placeholder="e.g. 32.5599"
                        class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Description / Notes</label>
                <textarea name="description" rows="3" required placeholder="Details on transit progress, vessel position, or inspection outcome..."
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Updated Estimated Arrival (Optional)</label>
                <input type="datetime-local" name="new_estimated_arrival"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('trackingModal').classList.add('hidden')"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-sm">Save Checkpoint</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Report Exception (Slide 08) -->
<div id="exceptionModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-900">Report Operational Exception</h3>
            <button type="button" onclick="document.getElementById('exceptionModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form method="POST" action="{{ route('shipments.exceptions.store', $shipment->id) }}" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Exception Category (Slide 08)</label>
                <select name="exception_type" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                    <option value="CUSTOMS_HOLD">CUSTOMS_HOLD</option>
                    <option value="WEATHER_DELAY">WEATHER_DELAY</option>
                    <option value="PORT_CONGESTION">PORT_CONGESTION</option>
                    <option value="DAMAGED">DAMAGED</option>
                    <option value="MISROUTED">MISROUTED</option>
                    <option value="DOCUMENTATION_ISSUE">DOCUMENTATION_ISSUE</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Severity</label>
                <select name="severity" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                    <option value="LOW">LOW</option>
                    <option value="MEDIUM" selected>MEDIUM</option>
                    <option value="HIGH">HIGH</option>
                    <option value="CRITICAL">CRITICAL</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Exception Headline</label>
                <input type="text" name="title" required placeholder="e.g. Typhoon warning along southern Pacific navigation arc"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Detailed Description</label>
                <textarea name="description" rows="3" required placeholder="Explain root cause, affected components, and immediate remediation steps..."
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Estimated Additional Delay (Hours)</label>
                <input type="number" name="additional_delay_hours" min="1" placeholder="e.g. 18"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('exceptionModal').classList.add('hidden')"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold shadow-sm">Raise Exception Alert</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Resolve Exception (Slide 08) -->
<div id="resolveModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-900">Resolve Exception</h3>
            <button type="button" onclick="document.getElementById('resolveModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form method="POST" id="resolveForm" action="" class="space-y-4 text-xs">
            @csrf
            @method('PATCH')
            <div class="text-slate-600 font-semibold" id="resolveTitlePreview"></div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Resolution Summary &amp; Corrective Action Notes</label>
                <textarea name="resolution_notes" rows="4" required placeholder="Detail the resolution, release permit number, or cargo inspection sign-off..."
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('resolveModal').classList.add('hidden')"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-semibold shadow-sm">Mark Resolved</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openResolveModal(id, title) {
        document.getElementById('resolveForm').action = '/exceptions/' + id + '/resolve';
        document.getElementById('resolveTitlePreview').innerText = 'Resolving: ' + title;
        document.getElementById('resolveModal').classList.remove('hidden');
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Collect coordinates
        const origin = @json([
            'lat' => $shipment->origin?->latitude,
            'lng' => $shipment->origin?->longitude,
            'name' => $shipment->origin?->name . ' (Origin)'
        ]);

        const destination = @json([
            'lat' => $shipment->destination?->latitude,
            'lng' => $shipment->destination?->longitude,
            'name' => $shipment->destination?->name . ' (Destination)'
        ]);

        const events = @json($shipment->trackingEvents->map(function ($e) {
            return [
                'lat' => $e->latitude,
                'lng' => $e->longitude,
                'name' => $e->location_name,
                'status' => $e->status,
                'time' => $e->event_time?->format('d M Y H:i'),
                'is_exception' => $e->is_exception,
            ];
        })->filter(fn ($e) => !empty($e['lat']) && !empty($e['lng']))->values());

        // Initialize Leaflet Map
        const centerLat = origin.lat || 0;
        const centerLng = origin.lng || 0;
        const map = L.map('shipmentMap').setView([centerLat, centerLng], 3);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        const latlngs = [];

        // Custom Icon helper
        function createColorIcon(color) {
            return L.divIcon({
                className: 'custom-pin',
                html: `<div style="background-color: ${color}; width: 14px; height: 14px; border-radius: 50%; border: 2.5px solid #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>`,
                iconSize: [14, 14],
                iconAnchor: [7, 7],
                popupAnchor: [0, -10]
            });
        }

        // Add Origin Marker
        if (origin.lat && origin.lng) {
            latlngs.push([origin.lat, origin.lng]);
            L.marker([origin.lat, origin.lng], { icon: createColorIcon('#10b981') })
                .addTo(map)
                .bindPopup(`<strong>Origin:</strong> ${origin.name}`);
        }

        // Add Checkpoint Markers
        events.forEach(function (ev) {
            latlngs.push([ev.lat, ev.lng]);
            const pinColor = ev.is_exception ? '#ef4444' : '#3b82f6';
            L.marker([ev.lat, ev.lng], { icon: createColorIcon(pinColor) })
                .addTo(map)
                .bindPopup(`<strong>${ev.status}</strong><br>${ev.name}<br><small>${ev.time}</small>`);
        });

        // Add Destination Marker
        if (destination.lat && destination.lng) {
            latlngs.push([destination.lat, destination.lng]);
            L.marker([destination.lat, destination.lng], { icon: createColorIcon('#dc2626') })
                .addTo(map)
                .bindPopup(`<strong>Destination:</strong> ${destination.name}`);
        }

        // Draw Polyline Route if 2 or more coordinates available
        if (latlngs.length >= 2) {
            const polyline = L.polyline(latlngs, {
                color: '#2563eb',
                weight: 3,
                opacity: 0.8,
                dashArray: '6, 8'
            }).addTo(map);

            map.fitBounds(polyline.getBounds(), { padding: [50, 50] });
        }
    });
</script>
@endpush
@endsection
