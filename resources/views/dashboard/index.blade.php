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
    });
</script>
@endpush
@endsection
