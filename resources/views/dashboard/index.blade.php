@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Logistics Visibility Dashboard</h1>
            <p class="text-sm text-slate-500 mt-1">
                Real-time operational overview, transit lifecycle tracking, and delay exceptions.
            </p>
        </div>
        <div class="flex items-center space-x-3">
            @if(Auth::user()->canManageShipments())
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                New Shipment
            </a>
            @endif
            <a href="{{ route('shipments.index') }}" class="inline-flex items-center px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 transition">
                View All Shipments
            </a>
        </div>
    </div>

    <!-- 6 KPI Metric Cards (Database-driven, Slide 10) -->
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
        <!-- Total Shipments -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Shipments</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-slate-900">{{ $totalShipments }}</span>
                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">All Time</span>
            </div>
        </div>

        <!-- In Transit -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">In Transit</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-blue-600">{{ $inTransitCount }}</span>
                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">Active</span>
            </div>
        </div>

        <!-- Delivered -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Delivered</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-emerald-600">{{ $deliveredCount }}</span>
                <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Complete</span>
            </div>
        </div>

        <!-- Delayed -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Delayed</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-amber-600">{{ $delayedCount }}</span>
                <span class="text-xs font-medium text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full">Attention</span>
            </div>
        </div>

        <!-- Open Exceptions -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Open Exceptions</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-red-600">{{ $openExceptionsCount }}</span>
                <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-0.5 rounded-full">Active</span>
            </div>
        </div>

        <!-- On-time Rate KPI -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">On-Time Rate</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-indigo-600">{{ $onTimeRate }}%</span>
                <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">KPI</span>
            </div>
        </div>
    </div>

    <!-- Charts Section (Chart.js, Slide 10 & 14) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Chart 1: Status Distribution -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 tracking-tight">Shipments by Lifecycle Status</h2>
            <p class="text-xs text-slate-500 mt-0.5">Distribution of shipments across operational stages</p>
            <div class="mt-4 h-64 relative flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Shipments by Carrier -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 tracking-tight">Shipments by Carrier Volume</h2>
            <p class="text-xs text-slate-500 mt-0.5">Fleet distribution and forwarder carrier allocations</p>
            <div class="mt-4 h-64 relative flex items-center justify-center">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tables Row: Recent Shipments & Exceptions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Shipments Table (2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Recent Shipments</h2>
                <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800">Browse All &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
                            <th class="py-3 px-4 font-semibold">Shipment</th>
                            <th class="py-3 px-4 font-semibold">Route</th>
                            <th class="py-3 px-4 font-semibold">Carrier</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 px-4 font-semibold">Delay / ETA</th>
                            <th class="py-3 px-4 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentShipments as $s)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                <a href="{{ route('shipments.show', $s->id) }}" class="text-blue-600 hover:underline">
                                    {{ $s->shipment_number }}
                                </a>
                                @if($s->reference_number)
                                <div class="text-xs text-slate-400 font-normal">{{ $s->reference_number }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                <div><span class="font-medium text-slate-700">{{ $s->origin?->city }}</span> &rarr; <span class="font-medium text-slate-700">{{ $s->destination?->city }}</span></div>
                                <div class="text-[11px] text-slate-400">{{ $s->cargo_type }}</div>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-700">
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
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                    Delayed +{{ $s->delay_hours }}h ({{ $s->delay_severity }})
                                </span>
                                @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    On Time
                                </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('shipments.show', $s->id) }}" class="text-xs font-medium text-blue-600 hover:text-blue-800">
                                    Details &rarr;
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400 text-sm">
                                No shipments registered yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Open Exceptions Panel (1 col) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Active Exceptions</h2>
                <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-red-100 text-red-700">
                    {{ $openExceptionsCount }} Open
                </span>
            </div>
            <div class="p-4 flex-grow space-y-3">
                @forelse($recentExceptions as $ex)
                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 transition space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-red-700">{{ $ex->exception_type }}</span>
                        <span class="text-[10px] uppercase font-bold px-1.5 py-0.5 rounded bg-amber-100 text-amber-800">{{ $ex->severity }}</span>
                    </div>
                    <div class="text-xs font-semibold text-slate-800 leading-snug">{{ $ex->title }}</div>
                    <div class="text-[11px] text-slate-500">
                        Shipment: <a href="{{ route('shipments.show', $ex->shipment_id) }}" class="text-blue-600 font-semibold hover:underline">{{ $ex->shipment?->shipment_number }}</a>
                    </div>
                    <div class="text-[10px] text-slate-400">
                        Detected: {{ $ex->detected_at?->diffForHumans() }}
                    </div>
                </div>
                @empty
                <div class="py-12 text-center text-slate-400 text-sm">
                    <svg class="w-8 h-8 mx-auto text-emerald-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    All shipments operating normally without active exceptions.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Status Doughnut Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusData = @json($statusChartData);
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(statusData),
                datasets: [{
                    data: Object.values(statusData),
                    backgroundColor: [
                        '#94a3b8', // CREATED
                        '#3b82f6', // BOOKED
                        '#6366f1', // PICKED_UP
                        '#f59e0b', // IN_TRANSIT
                        '#10b981', // DELIVERED
                        '#ef4444'  // CANCELLED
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
                        labels: { boxWidth: 12, font: { size: 11 } }
                    }
                }
            }
        });

        // Carrier Bar Chart
        const carrierCtx = document.getElementById('carrierChart').getContext('2d');
        const carrierData = @json($carrierCounts);
        new Chart(carrierCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(carrierData),
                datasets: [{
                    label: 'Shipments',
                    data: Object.values(carrierData),
                    backgroundColor: '#2563eb',
                    borderRadius: 6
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
                        ticks: { stepSize: 1, precision: 0 }
                    },
                    x: {
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
