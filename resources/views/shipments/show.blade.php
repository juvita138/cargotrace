@extends('layouts.app')

@section('title', "Shipment #{$shipment->shipment_number} - Pastel Theme")

@section('content')
<div class="space-y-6">
    <!-- Top Details Banner (Pastel Dominan Ungu) -->
    <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-3">
                    <h1 class="text-2xl font-black text-purple-950 tracking-tight">
                        Shipment #{{ $shipment->shipment_number }}
                    </h1>
                    @php
                        $pastelStatus = [
                            'CREATED' => 'bg-purple-100/90 text-purple-800 border-purple-200',
                            'BOOKED' => 'bg-indigo-100/90 text-indigo-800 border-indigo-200',
                            'PICKED_UP' => 'bg-violet-100/90 text-violet-800 border-violet-200',
                            'IN_TRANSIT' => 'bg-amber-100/90 text-amber-800 border-amber-200',
                            'DELIVERED' => 'bg-emerald-100/90 text-emerald-800 border-emerald-200',
                            'CANCELLED' => 'bg-rose-100/90 text-rose-800 border-rose-200',
                        ];
                    @endphp
                    <span class="px-3 py-1 text-[11px] font-bold rounded-full border {{ $pastelStatus[$shipment->current_status] ?? 'bg-purple-50 text-purple-800' }}">
                        {{ $shipment->current_status }}
                    </span>
                    @if($shipment->delay_status === 'DELAYED')
                    <span class="px-3 py-1 text-[11px] font-bold rounded-full bg-rose-100/90 text-rose-900 border border-rose-200 flex items-center">
                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping mr-1.5"></span>
                        DELAYED (+{{ $shipment->delay_hours }}h &bull; {{ $shipment->delay_severity }})
                    </span>
                    @else
                    <span class="px-3 py-1 text-[11px] font-bold rounded-full bg-emerald-100/90 text-emerald-800 border border-emerald-200">
                        ON TIME
                    </span>
                    @endif

                    @if($shipment->isPaid())
                    <span class="px-3 py-1 text-[11px] font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5"></span>
                        PAID ({{ $shipment->currency_code }} {{ number_format($shipment->paid_amount, 2) }})
                    </span>
                    @else
                    <span class="px-3 py-1 text-[11px] font-bold rounded-full bg-amber-100 text-amber-900 border border-amber-300 flex items-center">
                        <span class="w-2 h-2 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>
                        UNPAID
                    </span>
                    @endif
                </div>
                <p class="text-xs text-purple-800/70 mt-1.5">
                    Bill of Lading: <span class="font-bold text-purple-950">{{ $shipment->reference_number ?? 'N/A' }}</span> &bull;
                    Customer: <span class="font-bold text-purple-950">{{ $shipment->customer?->name }} ({{ $shipment->customer?->company ?? 'Direct Client' }})</span> &bull;
                    Carrier: <span class="font-bold text-purple-950">{{ $shipment->carrier?->name }}</span>
                </p>
            </div>

            <!-- Action Controls -->
            <div class="flex flex-wrap items-center gap-2">
                @if(Auth::user()->isCustomer())
                @if(!$shipment->isPaid())
                <a href="{{ route('shipments.payment', $shipment->id) }}"
                    class="px-4 py-2 text-xs font-bold rounded-xl bg-gradient-to-r from-emerald-500 via-teal-500 to-emerald-600 hover:from-emerald-600 hover:to-teal-700 text-white shadow-md shadow-emerald-200 transition-all hover:scale-[1.02] flex items-center space-x-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Pay in Multiple Currencies &rarr;</span>
                </a>
                @else
                <a href="{{ route('shipments.payment', $shipment->id) }}"
                    class="px-3.5 py-2 text-xs font-bold rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 transition flex items-center space-x-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>View Payment Receipt</span>
                </a>
                @endif
                @endif

                @if(Auth::user()->canManageShipments())
                <button type="button" onclick="document.getElementById('trackingModal').classList.remove('hidden')"
                    class="px-4 py-2 text-xs font-bold rounded-xl bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white shadow-md shadow-purple-300/40 transition-all hover:scale-[1.02]">
                    + Add Checkpoint
                </button>
                <button type="button" onclick="document.getElementById('exceptionModal').classList.remove('hidden')"
                    class="px-4 py-2 text-xs font-bold rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-800 border border-rose-200 transition">
                    ! Report Exception
                </button>
                <a href="{{ route('shipments.edit', $shipment->id) }}"
                    class="px-4 py-2 text-xs font-bold rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-800 border border-purple-200/70 transition">
                    Edit
                </a>
                @endif
            </div>
        </div>

        <!-- Progress Steps (Pastel Stepper) -->
        <div class="mt-6 pt-6 border-t border-purple-100">
            @php
                $stages = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];
                $currentIndex = array_search($shipment->current_status, $stages);
                if ($currentIndex === false) $currentIndex = 0;
            @endphp
            <div class="relative flex items-center justify-between">
                <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1.5 bg-purple-100 w-full z-0 rounded-full"></div>
                <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1.5 bg-gradient-to-r from-purple-400 via-violet-500 to-indigo-500 z-0 transition-all duration-500 rounded-full" style="width: {{ ($currentIndex / (count($stages) - 1)) * 100 }}%"></div>

                @foreach($stages as $idx => $st)
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-9 h-9 rounded-2xl flex items-center justify-center text-xs font-black transition-all shadow-sm
                        {{ $idx < $currentIndex ? 'bg-gradient-to-tr from-purple-500 to-violet-500 text-white' : ($idx === $currentIndex ? 'bg-gradient-to-tr from-purple-600 to-violet-500 text-white ring-4 ring-purple-200 shadow-md shadow-purple-300' : 'bg-white border-2 border-purple-200 text-purple-300') }}">
                        @if($idx < $currentIndex)
                        &#10003;
                        @else
                        {{ $idx + 1 }}
                        @endif
                    </div>
                    <span class="mt-2 text-[10px] font-bold tracking-wider uppercase {{ $idx <= $currentIndex ? 'text-purple-950 font-black' : 'text-purple-300' }}">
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

            <!-- Interactive Leaflet Map (Pastel Theme) -->
            <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 overflow-hidden">
                <div class="px-6 py-4 border-b border-purple-100 flex items-center justify-between bg-purple-50/30">
                    <div>
                        <h2 class="text-xs font-bold text-purple-950 uppercase tracking-wider">Geographical Route &amp; Real-Time Tracking</h2>
                        <p class="text-[11px] text-purple-700/60">Live coordinates via Leaflet.js &amp; OpenStreetMap</p>
                    </div>
                    <div class="text-[11px] font-bold text-purple-900 flex items-center space-x-3">
                        <span class="flex items-center"><span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-400 mr-1.5"></span>Origin</span>
                        <span class="flex items-center"><span class="inline-block w-2.5 h-2.5 rounded-full bg-violet-400 mr-1.5"></span>Transit</span>
                        <span class="flex items-center"><span class="inline-block w-2.5 h-2.5 rounded-full bg-purple-700 mr-1.5"></span>Destination</span>
                    </div>
                </div>
                <div id="shipmentMap" class="h-96 w-full z-0"></div>
                <div class="px-6 py-2.5 bg-purple-50/20 border-t border-purple-100 text-[11px] text-purple-800/70 flex justify-between">
                    <span>Route: <strong class="text-purple-950 font-bold">{{ $shipment->origin?->name }}</strong> &rarr; <strong class="text-purple-950 font-bold">{{ $shipment->destination?->name }}</strong></span>
                    <span>&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" class="hover:underline">OpenStreetMap contributors</a></span>
                </div>
            </div>

            <!-- Cargo Consignment Items Table (Pastel) -->
            <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 overflow-hidden">
                <div class="px-6 py-4 border-b border-purple-100 bg-purple-50/30 flex items-center justify-between">
                    <div>
                        <h2 class="text-xs font-bold text-purple-950 uppercase tracking-wider">Manifest Item Details</h2>
                        <p class="text-[11px] text-purple-700/60">Declared items, tariff codes, and commercial packaging</p>
                    </div>
                    <div class="text-xs font-bold text-purple-900">
                        Weight: {{ number_format($shipment->weight_kg) }} kg &bull; Volume: {{ number_format($shipment->volume_cbm, 2) }} CBM
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-purple-50/60 text-purple-900 uppercase tracking-wider border-b border-purple-100 text-[10px]">
                                <th class="py-2.5 px-4 font-bold">Description</th>
                                <th class="py-2.5 px-4 font-bold">Quantity / Unit</th>
                                <th class="py-2.5 px-4 font-bold">Weight</th>
                                <th class="py-2.5 px-4 font-bold">Dimensions</th>
                                <th class="py-2.5 px-4 font-bold">HS Code</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-purple-50">
                            @forelse($shipment->items as $item)
                            <tr class="hover:bg-purple-50/30">
                                <td class="py-3 px-4 font-bold text-purple-950">{{ $item->description }}</td>
                                <td class="py-3 px-4 text-purple-800">{{ $item->quantity }} {{ $item->unit }}</td>
                                <td class="py-3 px-4 text-purple-800">{{ number_format($item->weight_kg) }} kg</td>
                                <td class="py-3 px-4 text-purple-600">{{ $item->dimensions ?? 'N/A' }}</td>
                                <td class="py-3 px-4 font-mono text-purple-500 font-bold">{{ $item->hs_code ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-purple-400">
                                    No detailed items logged in manifest.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Consignment Metadata Grid (Pastel) -->
            <div class="bg-gradient-to-br from-purple-50/30 to-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 p-6 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                <div>
                    <span class="text-purple-400 uppercase tracking-wider block font-bold text-[9px]">Expected Departure</span>
                    <span class="font-black text-purple-950 text-sm mt-0.5 block">{{ $shipment->expected_departure?->format('d M Y H:i') }}</span>
                    <span class="text-purple-600 text-[10px]">Actual: {{ $shipment->actual_departure ? $shipment->actual_departure->format('d M Y H:i') : 'Pending' }}</span>
                </div>
                <div>
                    <span class="text-purple-400 uppercase tracking-wider block font-bold text-[9px]">Expected Delivery</span>
                    <span class="font-black text-purple-950 text-sm mt-0.5 block">{{ $shipment->expected_arrival?->format('d M Y H:i') }}</span>
                    <span class="text-purple-600 text-[10px]">Contract SLA</span>
                </div>
                <div>
                    <span class="text-purple-400 uppercase tracking-wider block font-bold text-[9px]">Estimated Arrival (ETA)</span>
                    <span class="font-black text-sm mt-0.5 block {{ $shipment->delay_status === 'DELAYED' ? 'text-rose-600' : 'text-emerald-600' }}">
                        {{ $shipment->estimated_arrival?->format('d M Y H:i') }}
                    </span>
                    <span class="text-[10px] {{ $shipment->delay_status === 'DELAYED' ? 'text-rose-500 font-bold' : 'text-purple-600' }}">
                        {{ $shipment->delay_status === 'DELAYED' ? "+{$shipment->delay_hours} hrs delay ({$shipment->delay_severity})" : 'On Schedule' }}
                    </span>
                </div>
                <div>
                    <span class="text-purple-400 uppercase tracking-wider block font-bold text-[9px]">Actual Delivery</span>
                    <span class="font-black text-purple-950 text-sm mt-0.5 block">
                        {{ $shipment->actual_arrival ? $shipment->actual_arrival->format('d M Y H:i') : '-' }}
                    </span>
                    <span class="text-purple-600 text-[10px]">
                        {{ $shipment->actual_arrival ? 'Delivered & Signed' : 'In Transit' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Right 1 Column: Live Weather & Timeline & Exceptions -->
        <div class="space-y-6">

            <!-- Multi-Currency Billing & Payment Card -->
            <div class="bg-white rounded-3xl border border-purple-200/80 shadow-sm shadow-purple-900/5 p-5 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-purple-100">
                    <div>
                        <span class="text-[9px] font-black uppercase tracking-widest text-purple-500">Billing &amp; Settlement</span>
                        <h2 class="text-xs font-bold text-purple-950 uppercase tracking-wider mt-0.5">Payment Status</h2>
                    </div>
                    @if($shipment->isPaid())
                    <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>PAID
                    </span>
                    @else
                    <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 border border-amber-300 flex items-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>UNPAID
                    </span>
                    @endif
                </div>

                @if($shipment->isPaid())
                <!-- Paid Breakdown -->
                <div class="bg-emerald-50/60 p-4 rounded-2xl border border-emerald-200 space-y-2 text-xs">
                    <div class="flex items-baseline justify-between">
                        <span class="text-emerald-800 font-bold text-[11px]">Amount Paid:</span>
                        <span class="text-base font-black text-emerald-950 font-mono">
                            {{ $shipment->currency?->symbol ?? $shipment->currency_code }} {{ number_format($shipment->paid_amount, 2) }} {{ $shipment->currency_code }}
                        </span>
                    </div>
                    <div class="text-[11px] text-emerald-900/80 pt-1 border-t border-emerald-200/60 space-y-1">
                        <div class="flex justify-between">
                            <span>Transaction Exchange Rate:</span>
                            <span class="font-bold">1 {{ $shipment->currency_code }} = Rp {{ number_format($shipment->exchange_rate, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Base Price (IDR):</span>
                            <span>Rp {{ number_format($shipment->total_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Metode:</span>
                            <span class="font-bold">{{ $shipment->payment_method ?? 'Bank Transfer' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Payment Time:</span>
                            <span>{{ $shipment->paid_at?->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>
                @if(Auth::user()->isAdmin() && $paymentBreakdown->isNotEmpty())
                <div class="bg-purple-50/70 p-4 rounded-2xl border border-purple-200 space-y-3 text-xs">
                    <div>
                        <h3 class="font-black text-purple-950">Payment Amount Summary</h3>
                        <p class="text-[10px] text-purple-700 mt-1">
                            The amount paid uses the transaction exchange rate; equivalents in other currencies use the current database rates.
                        </p>
                    </div>
                    <div class="space-y-2">
                        @foreach($paymentBreakdown as $conversion)
                        <div class="flex items-center justify-between border-t border-purple-100 pt-2">
                            <span class="font-semibold text-purple-800">
                                {{ $conversion['name'] }} ({{ $conversion['code'] }})
                            </span>
                            <span class="font-black text-purple-950">
                                {{ $conversion['formatted_amount'] }}
                                @if($conversion['is_paid_currency'])
                                <span class="text-[9px] text-emerald-700">(Paid)</span>
                                @endif
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                @else
                @if(Auth::user()->isCustomer())
                <!-- Unpaid CTA with Multi-Currency preview -->
                <div class="bg-purple-50/50 p-4 rounded-2xl border border-purple-200/70 space-y-3 text-xs">
                    <div class="flex items-baseline justify-between">
                        <span class="text-purple-700 font-bold text-[11px]">Freight Charge (IDR):</span>
                        <span class="text-lg font-black text-purple-950">
                            Rp {{ number_format($shipment->total_cost ?: 15000000, 0, ',', '.') }}
                        </span>
                    </div>
                    <p class="text-[11px] text-purple-700/80 leading-relaxed">
                        You can pay this bill in <strong>IDR, USD, SGD, or MYR</strong> with automatic exchange-rate conversion and no page reload.
                    </p>
                    <a href="{{ route('shipments.payment', $shipment->id) }}"
                        class="block w-full py-2.5 px-4 text-center rounded-xl font-black text-xs text-white bg-gradient-to-r from-purple-600 via-violet-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 shadow-md shadow-purple-300 transition-all hover:scale-[1.01]">
                        Choose Currency &amp; Pay Now &rarr;
                    </a>
                </div>
                @else
                <div class="bg-purple-50/50 p-4 rounded-2xl border border-purple-200/70 space-y-3 text-xs">
                    <div class="flex items-baseline justify-between">
                        <span class="text-purple-700 font-bold text-[11px]">Freight Charge (IDR):</span>
                        <span class="text-lg font-black text-purple-950">
                            Rp {{ number_format($shipment->total_cost ?: 15000000, 0, ',', '.') }}
                        </span>
                    </div>
                    <p class="text-[11px] text-purple-700/80 leading-relaxed">
                        Awaiting customer payment.
                    </p>
                </div>
                @endif
                @endif
            </div>

            <!-- Live Weather Integration Widget (Pastel Deep Plum/Purple) -->
            @if($weather)
            <div class="bg-gradient-to-br from-[#4A2D68] via-[#5D3A82] to-[#734A9E] text-white rounded-3xl shadow-lg shadow-purple-950/10 p-5 border border-purple-400/30">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[9px] font-black uppercase tracking-widest text-purple-200">Live External Weather API</span>
                        <h2 class="text-sm font-black text-white leading-tight mt-0.5">{{ $weather['location_name'] ?? 'Transit Location' }}</h2>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-black text-white">{{ $weather['temperature'] ?? '--' }}&deg;C</span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-white/20 flex items-center justify-between text-xs text-purple-100">
                    <div>
                        <span class="block font-bold text-white">{{ $weather['condition'] }}</span>
                        <span class="text-[10px] text-purple-200">Wind: {{ $weather['windspeed'] }} km/h</span>
                    </div>
                    <div class="text-right text-[10px] text-purple-200">
                        {{ $weather['source'] }}
                    </div>
                </div>
            </div>
            @endif

            <!-- Exceptions Management Box (Pastel) -->
            <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 p-5">
                <div class="flex items-center justify-between mb-3 pb-2 border-b border-purple-100">
                    <h2 class="text-xs font-bold text-purple-950 uppercase tracking-wider">Operational Exceptions</h2>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $shipment->openExceptions->count() > 0 ? 'bg-rose-100 text-rose-800 border border-rose-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                        {{ $shipment->openExceptions->count() }} Open
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($shipment->exceptions as $ex)
                    <div class="p-3.5 rounded-2xl border {{ $ex->status === 'RESOLVED' ? 'border-emerald-200 bg-emerald-50/50' : 'border-rose-200 bg-rose-50/50' }} space-y-1.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold {{ $ex->status === 'RESOLVED' ? 'text-emerald-800' : 'text-rose-800' }}">
                                {{ $ex->exception_type }}
                            </span>
                            <span class="text-[9px] font-bold uppercase px-2 py-0.5 rounded-full {{ $ex->status === 'RESOLVED' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                                {{ $ex->status }}
                            </span>
                        </div>
                        <div class="font-bold text-purple-950">{{ $ex->title }}</div>
                        <p class="text-slate-600 text-[11px]">{{ $ex->description }}</p>

                        @if($ex->status === 'RESOLVED')
                        <div class="text-[10px] text-emerald-800 bg-emerald-100/60 p-2 rounded-xl">
                            <strong>Resolution Note:</strong> {{ $ex->resolution_notes }}
                        </div>
                        @elseif(Auth::user()->canManageShipments())
                        <div class="pt-1">
                            <button type="button" onclick="openResolveModal({{ $ex->id }}, '{{ addslashes($ex->title) }}')"
                                class="text-[11px] font-bold text-purple-700 hover:text-purple-900 hover:underline">
                                Mark as Resolved &rarr;
                            </button>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="py-4 text-center text-xs text-purple-400">
                        No exceptions recorded for this consignment.
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Chronological Tracking Timeline (Pastel Purple) -->
            <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 p-5">
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-purple-100">
                    <h2 class="text-xs font-bold text-purple-950 uppercase tracking-wider">Tracking Timeline (Chronological)</h2>
                    <span class="text-[10px] font-bold text-purple-600 bg-purple-100 px-2 py-0.5 rounded-full">{{ $shipment->trackingEvents->count() }} events</span>
                </div>

                <div class="relative pl-6 space-y-6 before:content-[''] before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-purple-200">
                    @forelse($shipment->trackingEvents as $ev)
                    <div class="relative text-xs">
                        <!-- Icon Dot -->
                        <div class="absolute -left-6 top-0.5 w-5 h-5 rounded-full flex items-center justify-center font-bold text-[10px] text-white shadow-sm
                            {{ $ev->is_exception ? 'bg-rose-500 ring-2 ring-rose-200' : ($ev->status === 'DELIVERED' ? 'bg-emerald-500 ring-2 ring-emerald-200' : 'bg-purple-500 ring-2 ring-purple-200') }}">
                            @if($ev->is_exception)
                            !
                            @elseif($ev->status === 'DELIVERED')
                            &#10003;
                            @else
                            &bull;
                            @endif
                        </div>

                        <div class="flex items-baseline justify-between">
                            <span class="font-bold text-purple-950 {{ $ev->is_exception ? 'text-rose-700' : '' }}">
                                {{ $ev->status }}
                            </span>
                            <span class="text-[10px] text-purple-400">
                                {{ $ev->event_time?->format('d M, H:i') }}
                            </span>
                        </div>
                        <div class="text-[11px] font-semibold text-purple-900 mt-0.5">
                            {{ $ev->location_name }}
                        </div>
                        <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">
                            {{ $ev->description }}
                        </p>
                        @if($ev->latitude && $ev->longitude)
                        <div class="text-[10px] text-purple-400 font-mono mt-0.5">
                            Geo: {{ number_format($ev->latitude, 4) }}, {{ number_format($ev->longitude, 4) }}
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="text-xs text-purple-400 py-4">No tracking checkpoints recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 1: Add Tracking Event Checkpoint (Pastel Themed) -->
<div id="trackingModal" class="hidden fixed inset-0 bg-purple-950/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-purple-100 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-purple-100">
            <h3 class="text-sm font-bold text-purple-950 uppercase tracking-wider">Add Tracking Checkpoint</h3>
            <button type="button" onclick="document.getElementById('trackingModal').classList.add('hidden')" class="text-purple-400 hover:text-purple-600 text-lg font-bold">&times;</button>
        </div>
        <form method="POST" action="{{ route('shipments.tracking.store', $shipment->id) }}" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Milestone Status</label>
                <select name="status" required class="w-full px-3.5 py-2 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    <option value="IN_TRANSIT">IN_TRANSIT</option>
                    <option value="CUSTOMS_INSPECTION">CUSTOMS_INSPECTION</option>
                    <option value="ARRIVED_AT_HUB">ARRIVED_AT_HUB</option>
                    <option value="OUT_FOR_DELIVERY">OUT_FOR_DELIVERY</option>
                    <option value="DELIVERED">DELIVERED</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Location Name</label>
                <input type="text" name="location_name" required placeholder="e.g. Suez Canal Transit Control Point"
                    class="w-full px-3.5 py-2 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Latitude</label>
                    <input type="number" step="0.0001" name="latitude" placeholder="e.g. 29.9765"
                        class="w-full px-3.5 py-2 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                </div>
                <div>
                    <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Longitude</label>
                    <input type="number" step="0.0001" name="longitude" placeholder="e.g. 32.5599"
                        class="w-full px-3.5 py-2 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                </div>
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Description / Notes</label>
                <textarea name="description" rows="3" required placeholder="Details on transit progress, vessel position, or inspection outcome..."
                    class="w-full px-3.5 py-2 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950"></textarea>
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Updated Estimated Arrival (Optional)</label>
                <input type="datetime-local" name="new_estimated_arrival"
                    class="w-full px-3.5 py-2 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('trackingModal').classList.add('hidden')"
                    class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-800 rounded-xl font-bold">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white rounded-xl font-bold shadow-md shadow-purple-200">Save Checkpoint</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Report Exception (Pastel Themed) -->
<div id="exceptionModal" class="hidden fixed inset-0 bg-purple-950/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-purple-100 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-purple-100">
            <h3 class="text-sm font-bold text-purple-950 uppercase tracking-wider">Report Operational Exception</h3>
            <button type="button" onclick="document.getElementById('exceptionModal').classList.add('hidden')" class="text-purple-400 hover:text-purple-600 text-lg font-bold">&times;</button>
        </div>
        <form method="POST" action="{{ route('shipments.exceptions.store', $shipment->id) }}" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Exception Category (Slide 08)</label>
                <select name="exception_type" required class="w-full px-3.5 py-2 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    <option value="CUSTOMS_HOLD">CUSTOMS_HOLD</option>
                    <option value="WEATHER_DELAY">WEATHER_DELAY</option>
                    <option value="PORT_CONGESTION">PORT_CONGESTION</option>
                    <option value="DAMAGED">DAMAGED</option>
                    <option value="MISROUTED">MISROUTED</option>
                    <option value="DOCUMENTATION_ISSUE">DOCUMENTATION_ISSUE</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Severity</label>
                <select name="severity" required class="w-full px-3.5 py-2 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    <option value="LOW">LOW</option>
                    <option value="MEDIUM" selected>MEDIUM</option>
                    <option value="HIGH">HIGH</option>
                    <option value="CRITICAL">CRITICAL</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Exception Headline</label>
                <input type="text" name="title" required placeholder="e.g. Typhoon warning along southern Pacific navigation arc"
                    class="w-full px-3.5 py-2 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Detailed Description</label>
                <textarea name="description" rows="3" required placeholder="Explain root cause, affected components, and immediate remediation steps..."
                    class="w-full px-3.5 py-2 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950"></textarea>
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Estimated Additional Delay (Hours)</label>
                <input type="number" name="additional_delay_hours" min="1" placeholder="e.g. 18"
                    class="w-full px-3.5 py-2 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('exceptionModal').classList.add('hidden')"
                    class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-800 rounded-xl font-bold">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-xl font-bold shadow-md shadow-rose-200">Raise Exception Alert</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Resolve Exception (Pastel Themed) -->
<div id="resolveModal" class="hidden fixed inset-0 bg-purple-950/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-purple-100 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-purple-100">
            <h3 class="text-sm font-bold text-purple-950 uppercase tracking-wider">Resolve Exception</h3>
            <button type="button" onclick="document.getElementById('resolveModal').classList.add('hidden')" class="text-purple-400 hover:text-purple-600 text-lg font-bold">&times;</button>
        </div>
        <form method="POST" id="resolveForm" action="" class="space-y-4 text-xs">
            @csrf
            @method('PATCH')
            <div class="text-purple-900 font-bold" id="resolveTitlePreview"></div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Resolution Summary &amp; Corrective Action Notes</label>
                <textarea name="resolution_notes" rows="4" required placeholder="Detail the resolution, release permit number, or cargo inspection sign-off..."
                    class="w-full px-3.5 py-2 border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950"></textarea>
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('resolveModal').classList.add('hidden')"
                    class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-800 rounded-xl font-bold">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl font-bold shadow-md shadow-emerald-200">Mark Resolved</button>
            </div>
        </form>
    </div>
</div>

@php
    $originData = [
        'lat' => $shipment->origin?->latitude ? (float) $shipment->origin->latitude : null,
        'lng' => $shipment->origin?->longitude ? (float) $shipment->origin->longitude : null,
        'name' => ($shipment->origin?->name ?? 'Origin') . ' (Origin)'
    ];

    $destinationData = [
        'lat' => $shipment->destination?->latitude ? (float) $shipment->destination->latitude : null,
        'lng' => $shipment->destination?->longitude ? (float) $shipment->destination->longitude : null,
        'name' => ($shipment->destination?->name ?? 'Destination') . ' (Destination)'
    ];

    $eventsData = $shipment->trackingEvents
        ->filter(fn ($e) => !empty($e->latitude) && !empty($e->longitude))
        ->map(fn ($e) => [
            'lat' => (float) $e->latitude,
            'lng' => (float) $e->longitude,
            'name' => $e->location_name,
            'status' => $e->status,
            'time' => $e->event_time?->format('d M Y H:i'),
            'is_exception' => (bool) $e->is_exception,
        ])
        ->values()
        ->toArray();
@endphp

@push('scripts')
<script>
    function openResolveModal(id, title) {
        document.getElementById('resolveForm').action = '/exceptions/' + id + '/resolve';
        document.getElementById('resolveTitlePreview').innerText = 'Resolving: ' + title;
        document.getElementById('resolveModal').classList.remove('hidden');
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Collect coordinates
        const origin = @json($originData);
        const destination = @json($destinationData);
        const events = @json($eventsData);

        // Initialize Leaflet Map
        const centerLat = origin.lat || 0;
        const centerLng = origin.lng || 0;
        const map = L.map('shipmentMap').setView([centerLat, centerLng], 3);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        const latlngs = [];

        // Custom Pastel Icon helper
        function createColorIcon(color) {
            return L.divIcon({
                className: 'custom-pin',
                html: `<div style="background-color: ${color}; width: 14px; height: 14px; border-radius: 50%; border: 2.5px solid #ffffff; box-shadow: 0 2px 5px rgba(88,28,135,0.3);"></div>`,
                iconSize: [14, 14],
                iconAnchor: [7, 7],
                popupAnchor: [0, -10]
            });
        }

        // Add Origin Marker (Pastel Mint)
        if (origin.lat && origin.lng) {
            latlngs.push([origin.lat, origin.lng]);
            L.marker([origin.lat, origin.lng], { icon: createColorIcon('#34D399') })
                .addTo(map)
                .bindPopup(`<strong>Origin:</strong> ${origin.name}`);
        }

        // Add Checkpoint Markers (Pastel Lavender / Rose)
        events.forEach(function (ev) {
            latlngs.push([ev.lat, ev.lng]);
            const pinColor = ev.is_exception ? '#FB7185' : '#A78BFA';
            L.marker([ev.lat, ev.lng], { icon: createColorIcon(pinColor) })
                .addTo(map)
                .bindPopup(`<strong>${ev.status}</strong><br>${ev.name}<br><small>${ev.time}</small>`);
        });

        // Add Destination Marker (Pastel Deep Violet)
        if (destination.lat && destination.lng) {
            latlngs.push([destination.lat, destination.lng]);
            L.marker([destination.lat, destination.lng], { icon: createColorIcon('#7C3AED') })
                .addTo(map)
                .bindPopup(`<strong>Destination:</strong> ${destination.name}`);
        }

        // Draw Polyline Route with Pastel Purple
        if (latlngs.length >= 2) {
            const polyline = L.polyline(latlngs, {
                color: '#8B5CF6',
                weight: 3.5,
                opacity: 0.85,
                dashArray: '6, 8'
            }).addTo(map);

            map.fitBounds(polyline.getBounds(), { padding: [50, 50] });
        }
    });
</script>
@endpush
@endsection
