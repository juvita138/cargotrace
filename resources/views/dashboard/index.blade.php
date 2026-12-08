@extends('layouts.app')

@section('title', 'Dashboard - Pastel Theme')

@section('content')
<div class="space-y-6">
    <!-- Header Section Pastel -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gradient-to-r from-purple-100/70 via-violet-50/80 to-fuchsia-50/60 p-6 rounded-3xl shadow-sm shadow-purple-900/5 border border-purple-200/70">
        <div>
            <div class="flex items-center space-x-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-purple-500 animate-pulse"></span>
                <span class="text-[11px] font-bold text-purple-700 uppercase tracking-widest">Pastel Control Tower</span>
            </div>
            <h1 class="text-2xl font-black text-purple-950 tracking-tight mt-1">Logistics Visibility Dashboard</h1>
            <p class="text-xs text-purple-800/70 mt-1">
                Real-time operational overview, transit lifecycle tracking, and delay exceptions in soft pastel palette.
            </p>
        </div>
        <div class="flex items-center space-x-3">
            @if(Auth::user()->canManageShipments())
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl shadow-md shadow-purple-300/40 text-xs font-bold text-white bg-gradient-to-r from-purple-500 via-violet-500 to-indigo-500 hover:from-purple-600 hover:to-indigo-600 transition-all hover:scale-[1.02]">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                New Shipment
            </a>
            @endif
            <a href="{{ route('shipments.index') }}" class="inline-flex items-center px-4 py-2.5 border border-purple-200/80 rounded-xl text-xs font-bold text-purple-800 bg-white/80 hover:bg-white shadow-sm transition">
                Browse Consignments &rarr;
            </a>
        </div>
    </div>

    <!-- 6 KPI Metric Cards (Pastel Dominan Ungu, Slide 10) -->
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
        <!-- Total Shipments (Pastel Lavender) -->
        <div class="bg-gradient-to-br from-purple-100/60 to-white p-5 rounded-2xl border border-purple-200/80 shadow-sm shadow-purple-900/5 hover:border-purple-300 transition">
            <div class="text-[10px] font-bold text-purple-700 uppercase tracking-wider">Total Consignments</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-black text-purple-950">{{ $totalShipments }}</span>
                <span class="text-[10px] font-bold text-purple-800 bg-purple-200/70 px-2 py-0.5 rounded-full">All Time</span>
            </div>
        </div>

        <!-- In Transit (Pastel Violet) -->
        <div class="bg-gradient-to-br from-violet-100/60 to-white p-5 rounded-2xl border border-violet-200/80 shadow-sm shadow-violet-900/5 hover:border-violet-300 transition">
            <div class="text-[10px] font-bold text-violet-700 uppercase tracking-wider">Active In Transit</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-black text-violet-900">{{ $inTransitCount }}</span>
                <span class="text-[10px] font-bold text-violet-800 bg-violet-200/70 px-2 py-0.5 rounded-full">Moving</span>
            </div>
        </div>

        <!-- Delivered (Pastel Mint) -->
        <div class="bg-gradient-to-br from-emerald-100/50 to-white p-5 rounded-2xl border border-emerald-200/80 shadow-sm shadow-emerald-900/5 hover:border-emerald-300 transition">
            <div class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider">Delivered</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-black text-emerald-800">{{ $deliveredCount }}</span>
                <span class="text-[10px] font-bold text-emerald-800 bg-emerald-200/60 px-2 py-0.5 rounded-full">Complete</span>
            </div>
        </div>

        <!-- Delayed (Pastel Peach) -->
        <div class="bg-gradient-to-br from-amber-100/50 to-white p-5 rounded-2xl border border-amber-200/80 shadow-sm shadow-amber-900/5 hover:border-amber-300 transition">
            <div class="text-[10px] font-bold text-amber-800 uppercase tracking-wider">Delayed</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-black text-amber-900">{{ $delayedCount }}</span>
                <span class="text-[10px] font-bold text-amber-800 bg-amber-200/60 px-2 py-0.5 rounded-full">Attention</span>
            </div>
        </div>

        <!-- Open Exceptions (Pastel Rose) -->
        <div class="bg-gradient-to-br from-rose-100/50 to-white p-5 rounded-2xl border border-rose-200/80 shadow-sm shadow-rose-900/5 hover:border-rose-300 transition">
            <div class="text-[10px] font-bold text-rose-800 uppercase tracking-wider">Disruptions</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-black text-rose-900">{{ $openExceptionsCount }}</span>
                <span class="text-[10px] font-bold text-rose-800 bg-rose-200/60 px-2 py-0.5 rounded-full">Open</span>
            </div>
        </div>

        <!-- On-time Rate KPI (Pastel Fuchsia / Orchid) -->
        <div class="bg-gradient-to-br from-fuchsia-100/50 to-white p-5 rounded-2xl border border-fuchsia-200/80 shadow-sm shadow-fuchsia-900/5 hover:border-fuchsia-300 transition">
            <div class="text-[10px] font-bold text-fuchsia-800 uppercase tracking-wider">On-Time SLA</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-black text-fuchsia-900">{{ $onTimeRate }}%</span>
                <span class="text-[10px] font-bold text-fuchsia-800 bg-fuchsia-200/60 px-2 py-0.5 rounded-full">KPI</span>
            </div>
        </div>
    </div>

    <!-- Global Fleet Live Tracking Map (Slide 5 & 10) -->
    <div id="live-locations" class="scroll-mt-20 bg-white rounded-3xl border border-purple-200/80 shadow-sm shadow-purple-900/5 overflow-hidden">
        <div class="p-6 border-b border-purple-100/80 bg-gradient-to-r from-purple-50/60 via-violet-50/40 to-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-violet-500 animate-pulse"></span>
                    <span class="text-[11px] font-bold text-violet-700 uppercase tracking-widest">Global Fleet Visibility</span>
                </div>
                <h2 class="text-lg font-black text-purple-950 tracking-tight mt-0.5">Interactive Real-Time Fleet Map</h2>
                <p class="text-xs text-purple-800/70">Geographical positioning of all active consignments across ocean lanes &amp; air corridors</p>
            </div>

            <!-- Map Interactive Filter Controls -->
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="filterFleetMap('all')" id="btnFilterAll" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-purple-600 text-white shadow-sm shadow-purple-400/40">
                    Semua Rute ({{ count($mapShipments) }})
                </button>
                <button type="button" onclick="filterFleetMap('transit')" id="btnFilterTransit" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-purple-100/70 text-purple-800 hover:bg-purple-200/70">
                    In Transit ({{ $inTransitCount }})
                </button>
                <button type="button" onclick="filterFleetMap('delayed')" id="btnFilterDelayed" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-amber-100/70 text-amber-800 hover:bg-amber-200/70">
                    Delayed ({{ $delayedCount }})
                </button>
                <button type="button" onclick="resetMapFleetView()" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-white border border-purple-200 text-purple-700 hover:bg-purple-50">
                    ⟲ Reset View
                </button>
            </div>
        </div>

        <!-- Leaflet Map Container -->
        <div class="relative">
            <div id="globalFleetMap" class="w-full h-[440px] z-0"></div>

            <!-- Floating Quick Summary Legend on top-right of map -->
            <div class="absolute top-4 right-4 z-[400] bg-white/95 backdrop-blur-md px-4 py-2.5 rounded-2xl border border-purple-200 shadow-md text-[11px] text-purple-950 font-bold hidden sm:flex items-center space-x-3.5">
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-emerald-400 mr-1.5 shadow-sm"></span>Origin</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-violet-500 mr-1.5 shadow-sm animate-pulse"></span>Current / In Transit</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-rose-500 mr-1.5 shadow-sm"></span>Delayed / Exception</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-purple-900 mr-1.5 shadow-sm"></span>Destination</span>
            </div>
        </div>

        <!-- Map Footer with corridor preview -->
        <div class="px-6 py-3 bg-purple-50/40 border-t border-purple-100/80 flex flex-col sm:flex-row sm:items-center sm:justify-between text-xs text-purple-800/80 gap-2">
            <div class="flex items-center space-x-2">
                <span class="font-bold text-purple-950">Active Corridors:</span>
                <span>Jakarta &rarr; Rotterdam &bull; Singapore &rarr; Los Angeles &bull; Jakarta &rarr; Sydney &bull; Jakarta &rarr; Frankfurt</span>
            </div>
            <div class="text-[11px] text-purple-600 font-medium">
                Klik pin atau rute di peta untuk popup rute &bull; Klik <a href="{{ route('shipments.index') }}" class="font-bold text-purple-800 underline hover:text-purple-950">Shipments</a> untuk daftar lengkap
            </div>
        </div>
    </div>

    <!-- Charts Section Pastel (Chart.js, Slide 10 & 14) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Chart 1: Status Distribution -->
        <div class="bg-white p-6 rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-purple-950 uppercase tracking-wider">Lifecycle Status Distribution</h2>
                    <p class="text-xs text-purple-700/60 mt-0.5">Stages across all recorded consignments</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-purple-100 text-purple-800">Doughnut</span>
            </div>
            <div class="mt-4 h-64 relative flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Shipments by Carrier -->
        <div class="bg-white p-6 rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-purple-950 uppercase tracking-wider">Carrier Volume Share</h2>
                    <p class="text-xs text-purple-700/60 mt-0.5">Transport forwarder allocations</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-violet-100 text-violet-800">Bar Chart</span>
            </div>
            <div class="mt-4 h-64 relative flex items-center justify-center">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tables Row: Recent Shipments & Exceptions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Shipments Table (2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-purple-100/70 flex items-center justify-between bg-purple-50/30">
                <h2 class="text-sm font-bold text-purple-950 uppercase tracking-wider">Recent Shipments</h2>
                <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-purple-700 hover:text-purple-900">Browse All &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-purple-50/60 text-purple-900 text-[10px] uppercase tracking-wider border-b border-purple-100">
                            <th class="py-3 px-4 font-bold">Consignment #</th>
                            <th class="py-3 px-4 font-bold">Route</th>
                            <th class="py-3 px-4 font-bold">Carrier</th>
                            <th class="py-3 px-4 font-bold">Status</th>
                            <th class="py-3 px-4 font-bold">Delay Condition</th>
                            <th class="py-3 px-4 font-bold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-purple-50">
                        @forelse($recentShipments as $s)
                        <tr class="hover:bg-purple-50/40 transition">
                            <td class="py-3 px-4 font-bold text-purple-950">
                                <a href="{{ route('shipments.show', $s->id) }}" class="text-purple-700 hover:text-purple-900 hover:underline">
                                    {{ $s->shipment_number }}
                                </a>
                                @if($s->reference_number)
                                <div class="text-[10px] text-purple-400 font-normal">{{ $s->reference_number }}</div>
                                @endif
                                <div class="mt-0.5">
                                    @if($s->isPaid())
                                    <span class="inline-flex items-center text-[9px] font-bold text-emerald-800 bg-emerald-100/90 px-1.5 py-0.5 rounded border border-emerald-200">
                                        &#10003; Lunas ({{ $s->currency_code }} {{ number_format($s->paid_amount, 2) }})
                                    </span>
                                    @elseif(Auth::user()->isCustomer())
                                    <a href="{{ route('shipments.payment', $s->id) }}" class="inline-flex items-center text-[9px] font-bold text-amber-900 bg-amber-100/90 px-1.5 py-0.5 rounded border border-amber-200 hover:bg-amber-200">
                                        Bayar: Rp {{ number_format($s->total_cost ?: 15000000, 0, ',', '.') }} &rarr;
                                    </a>
                                    @else
                                    <span class="inline-flex items-center text-[9px] font-bold text-amber-900 bg-amber-100/90 px-1.5 py-0.5 rounded border border-amber-200">
                                        Belum dibayar: Rp {{ number_format($s->total_cost ?: 15000000, 0, ',', '.') }}
                                    </span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4 text-slate-700">
                                <div><span class="font-bold text-purple-900">{{ $s->origin?->city }}</span> &rarr; <span class="font-bold text-purple-900">{{ $s->destination?->city }}</span></div>
                                <div class="text-[10px] text-purple-400 truncate max-w-xs">{{ $s->cargo_type }}</div>
                            </td>
                            <td class="py-3 px-4 text-purple-900 font-medium">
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
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100/90 text-rose-800 border border-rose-200">
                                    +{{ $s->delay_hours }}h ({{ $s->delay_severity }})
                                </span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100/90 text-emerald-800 border border-emerald-200">
                                    On Time
                                </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('shipments.show', $s->id) }}" class="text-xs font-bold text-purple-700 hover:text-purple-900">
                                    View &rarr;
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-purple-400 text-xs">
                                No shipments registered yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Open Exceptions Panel (Pastel) -->
        <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-purple-100/70 flex items-center justify-between bg-purple-50/30">
                <h2 class="text-sm font-bold text-purple-950 uppercase tracking-wider">Active Exceptions</h2>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 border border-rose-200">
                    {{ $openExceptionsCount }} Open
                </span>
            </div>
            <div class="p-4 flex-grow space-y-3">
                @forelse($recentExceptions as $ex)
                <div class="p-3.5 rounded-2xl border border-purple-100 bg-purple-50/20 hover:bg-purple-50/50 transition space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-rose-800">{{ $ex->exception_type }}</span>
                        <span class="text-[9px] uppercase font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200">{{ $ex->severity }}</span>
                    </div>
                    <div class="text-xs font-bold text-purple-950 leading-snug">{{ $ex->title }}</div>
                    <div class="text-[10px] text-purple-600">
                        Shipment: <a href="{{ route('shipments.show', $ex->shipment_id) }}" class="text-purple-800 font-bold hover:underline">#{{ $ex->shipment?->shipment_number }}</a>
                    </div>
                    <div class="text-[10px] text-purple-400">
                        Detected: {{ $ex->detected_at?->diffForHumans() }}
                    </div>
                </div>
                @empty
                <div class="py-12 text-center text-purple-400 text-xs">
                    <svg class="w-8 h-8 mx-auto text-emerald-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    All consignments moving on schedule without disruptions.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Status Pastel Doughnut Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusData = @json($statusChartData);
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(statusData),
                datasets: [{
                    data: Object.values(statusData),
                    backgroundColor: [
                        '#DDD6FE', // CREATED (Soft Lilac)
                        '#C4B5FD', // BOOKED (Light Violet)
                        '#A78BFA', // PICKED_UP (Lavender)
                        '#FDE68A', // IN_TRANSIT (Pastel Butter Yellow)
                        '#A7F3D0', // DELIVERED (Pastel Mint)
                        '#FECDD3'  // CANCELLED (Pastel Rose)
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, font: { size: 10, weight: 'bold' }, color: '#4C1D95' }
                    }
                }
            }
        });

        // Carrier Pastel Bar Chart
        const carrierCtx = document.getElementById('carrierChart').getContext('2d');
        const carrierData = @json($carrierCounts);
        new Chart(carrierCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(carrierData),
                datasets: [{
                    label: 'Consignments',
                    data: Object.values(carrierData),
                    backgroundColor: '#A78BFA',
                    hoverBackgroundColor: '#8B5CF6',
                    borderRadius: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0, font: { size: 10 }, color: '#6B21A8' },
                        grid: { color: '#F3E8FF' }
                    },
                    x: {
                        ticks: { font: { size: 10, weight: 'bold' }, color: '#4C1D95' },
                        grid: { display: false }
                    }
                }
            }
        });

        // 3. Interactive Global Fleet Live Leaflet Map
        const mapShipments = @json($mapShipments);
        const fleetMap = L.map('globalFleetMap', {
            scrollWheelZoom: false
        }).setView([20, 40], 2.5);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(fleetMap);

        // Custom Pin Generator with Pastel styling
        function createFleetPin(color, isPulsing = false) {
            const pulse = isPulsing ? 'animate-pulse' : '';
            return L.divIcon({
                className: 'custom-fleet-pin',
                html: `<div style="background-color: ${color}; width: 14px; height: 14px; border-radius: 50%; border: 2.5px solid #ffffff; box-shadow: 0 2px 8px rgba(67,24,120,0.35);" class="${pulse}"></div>`,
                iconSize: [14, 14],
                iconAnchor: [7, 7],
                popupAnchor: [0, -10]
            });
        }

        const mapLayerGroup = L.layerGroup().addTo(fleetMap);
        let allCoordinates = [];

        function drawFleetCorridors(filter = 'all') {
            mapLayerGroup.clearLayers();
            allCoordinates = [];

            mapShipments.forEach(function (s) {
                if (filter === 'transit' && !s.is_transit) return;
                if (filter === 'delayed' && !s.is_delayed) return;

                // 1. Polyline Corridor
                if (s.route_points && s.route_points.length >= 2) {
                    const strokeColor = s.is_delayed ? '#F59E0B' : '#8B5CF6';
                    const poly = L.polyline(s.route_points, {
                        color: strokeColor,
                        weight: 3.5,
                        opacity: 0.85,
                        dashArray: '6, 8'
                    });
                    mapLayerGroup.addLayer(poly);
                }

                // 2. Origin Marker
                if (s.origin_coord) {
                    allCoordinates.push(s.origin_coord);
                    const origMarker = L.marker(s.origin_coord, {
                        icon: createFleetPin('#34D399')
                    });
                    origMarker.bindPopup(`
                        <div style="font-family: inherit; font-size: 11px;">
                            <span style="background-color: #D1FAE5; color: #065F46; padding: 2px 6px; border-radius: 9999px; font-weight: bold; font-size: 9px;">ORIGIN PORT</span>
                            <div style="font-weight: bold; color: #1E1B4B; margin-top: 4px; font-size: 12px;">${s.origin}</div>
                            <div style="color: #6B7280; font-size: 10px;">Consignment: <strong>${s.shipment_number}</strong></div>
                        </div>
                    `);
                    mapLayerGroup.addLayer(origMarker);
                }

                // 3. Current Waypoint Marker
                if (s.current_coord) {
                    allCoordinates.push(s.current_coord);
                    const currentPinColor = s.is_delayed ? '#FB7185' : '#8B5CF6';
                    const currMarker = L.marker(s.current_coord, {
                        icon: createFleetPin(currentPinColor, true)
                    });

                    const statusPill = s.is_delayed
                        ? `<span style="background-color: #FEF3C7; color: #92400E; padding: 2px 7px; border-radius: 9999px; font-weight: bold; font-size: 10px;">DELAYED</span>`
                        : `<span style="background-color: #EDE9FE; color: #5B21B6; padding: 2px 7px; border-radius: 9999px; font-weight: bold; font-size: 10px;">${s.status_label || s.status}</span>`;

                    currMarker.bindPopup(`
                        <div style="font-family: inherit; font-size: 12px; min-width: 210px; padding: 2px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                <strong style="color: #3F255C; font-size: 13px;">${s.shipment_number}</strong>
                                ${statusPill}
                            </div>
                            <div style="color: #7C3AED; font-weight: bold; font-size: 11px; margin-bottom: 4px;">
                                ${s.carrier} (${s.carrier_mode})
                            </div>
                            <div style="font-size: 11px; color: #4B5563; line-height: 1.4; margin-bottom: 8px;">
                                <div><strong>Rute:</strong> ${s.origin} &rarr; ${s.destination}</div>
                                <div><strong>Posisi:</strong> ${s.current_location}</div>
                            </div>
                            <div style="border-top: 1px solid #F3E8FF; padding-top: 6px;">
                                <a href="${s.url}" style="display: block; text-align: center; background: linear-gradient(to right, #8B5CF6, #6D28D9); color: #ffffff; padding: 5px 10px; border-radius: 8px; font-weight: bold; font-size: 11px; text-decoration: none;">
                                    Detail Pelacakan &amp; Rute &rarr;
                                </a>
                            </div>
                        </div>
                    `);
                    mapLayerGroup.addLayer(currMarker);
                }

                // 4. Destination Marker
                if (s.dest_coord) {
                    allCoordinates.push(s.dest_coord);
                    const destMarker = L.marker(s.dest_coord, {
                        icon: createFleetPin('#581C87')
                    });
                    destMarker.bindPopup(`
                        <div style="font-family: inherit; font-size: 11px;">
                            <span style="background-color: #EDE9FE; color: #581C87; padding: 2px 6px; border-radius: 9999px; font-weight: bold; font-size: 9px;">DESTINATION PORT</span>
                            <div style="font-weight: bold; color: #1E1B4B; margin-top: 4px; font-size: 12px;">${s.destination}</div>
                            <div style="color: #6B7280; font-size: 10px;">Consignment: <strong>${s.shipment_number}</strong></div>
                        </div>
                    `);
                    mapLayerGroup.addLayer(destMarker);
                }
            });

            if (allCoordinates.length > 0) {
                fleetMap.fitBounds(L.latLngBounds(allCoordinates), { padding: [40, 40], maxZoom: 5 });
            }
        }

        // Draw initially
        drawFleetCorridors('all');

        // Handle Map Invalidation after layout settled
        setTimeout(() => {
            fleetMap.invalidateSize();
        }, 300);

        // Filter Handlers
        window.filterFleetMap = function(type) {
            ['btnFilterAll', 'btnFilterTransit', 'btnFilterDelayed'].forEach(id => {
                const btn = document.getElementById(id);
                if (btn) {
                    btn.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-purple-100/70 text-purple-800 hover:bg-purple-200/70';
                }
            });

            if (type === 'all') {
                document.getElementById('btnFilterAll').className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-purple-600 text-white shadow-sm shadow-purple-400/40';
            } else if (type === 'transit') {
                document.getElementById('btnFilterTransit').className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-purple-600 text-white shadow-sm shadow-purple-400/40';
            } else if (type === 'delayed') {
                document.getElementById('btnFilterDelayed').className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-amber-600 text-white shadow-sm shadow-amber-400/40';
            }

            drawFleetCorridors(type);
        };

        window.resetMapFleetView = function() {
            if (allCoordinates.length > 0) {
                fleetMap.fitBounds(L.latLngBounds(allCoordinates), { padding: [40, 40], maxZoom: 5 });
            } else {
                fleetMap.setView([20, 40], 2.5);
            }
        };
    });
</script>
@endpush
@endsection
