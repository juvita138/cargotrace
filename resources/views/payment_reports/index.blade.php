@extends('layouts.app')

@section('title', 'Payment Reports - CargoTrace')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-purple-100/70 via-violet-50/80 to-fuchsia-50/60 p-6 rounded-3xl border border-purple-200/70">
        <span class="text-[11px] font-bold text-purple-700 uppercase tracking-widest">Financial Report</span>
        <h1 class="text-2xl font-black text-purple-950 mt-1">Customer Payment Report</h1>
        <p class="text-xs text-purple-800/70 mt-1">
            Equivalent totals are based on the amount and exchange rate recorded at transaction time.
            Conversions to other currencies use the current database exchange rates.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-purple-100 shadow-sm">
            <span class="text-[10px] font-bold text-purple-500 uppercase tracking-wider">Total IDR Equivalent</span>
            <p class="text-xl font-black text-purple-950 mt-2">Rp {{ number_format($totalPaidIdr, 0, ',', '.') }}</p>
            <p class="text-[10px] text-purple-500 mt-1">{{ $paymentCount }} completed payments</p>
        </div>
        @foreach($equivalents as $equivalent)
        <div class="bg-white p-5 rounded-3xl border border-purple-100 shadow-sm">
            <span class="text-[10px] font-bold text-purple-500 uppercase tracking-wider">{{ $equivalent['name'] }}</span>
            <p class="text-xl font-black text-purple-950 mt-2">{{ $equivalent['formatted_total'] }}</p>
            <p class="text-[10px] text-purple-500 mt-1">Equivalent in {{ $equivalent['code'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="bg-white rounded-3xl border border-purple-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-purple-100">
            <h2 class="text-sm font-black text-purple-950">Totals by Payment Currency</h2>
            <p class="text-[11px] text-purple-500 mt-1">Actual amounts paid by customers, grouped by transaction currency.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-purple-50/70 text-purple-800 uppercase text-[10px]">
                    <tr>
                        <th class="py-3 px-5">Currency</th>
                        <th class="py-3 px-5">Transaction Count</th>
                        <th class="py-3 px-5 text-right">Actual Amount Paid</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-50">
                    @forelse($paidByCurrency as $currencyTotal)
                    <tr>
                        <td class="py-3 px-5 font-bold text-purple-950">{{ $currencyTotal->currency_code }}</td>
                        <td class="py-3 px-5 text-purple-700">{{ $currencyTotal->payment_count }}</td>
                        <td class="py-3 px-5 text-right font-black text-purple-950">
                            {{ $currencyTotal->formatted_total }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-8 px-5 text-center text-purple-400">No customer payments yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-purple-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-purple-100">
            <h2 class="text-sm font-black text-purple-950">Payment History</h2>
            <p class="text-[11px] text-purple-500 mt-1">Actual amount paid and IDR equivalent for each shipment.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-purple-50/70 text-purple-800 uppercase text-[10px]">
                    <tr>
                        <th class="py-3 px-5">Customer</th>
                        <th class="py-3 px-5">Shipment</th>
                        <th class="py-3 px-5">Paid</th>
                        <th class="py-3 px-5 text-right">IDR Equivalent</th>
                        <th class="py-3 px-5">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-50">
                    @forelse($payments as $payment)
                    <tr>
                        <td class="py-3 px-5">
                            <span class="font-bold text-purple-950">{{ $payment->customer?->name ?? 'Customer unavailable' }}</span>
                        </td>
                        <td class="py-3 px-5">
                            <a href="{{ route('shipments.show', $payment->id) }}" class="font-bold text-purple-700 hover:underline">
                                {{ $payment->shipment_number }}
                            </a>
                        </td>
                        <td class="py-3 px-5 font-semibold text-purple-900">
                            {{ $payment->currency?->format((float) $payment->paid_amount) ?? number_format((float) $payment->paid_amount, 2, '.', ',') . ' ' . $payment->currency_code }}
                        </td>
                        <td class="py-3 px-5 text-right font-bold text-purple-950">
                            Rp {{ number_format((float) $payment->paid_amount_idr, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-5 text-purple-600">{{ $payment->paid_at?->format('d M Y H:i') ?? 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 px-5 text-center text-purple-400">No payment history yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
        <div class="p-4 border-t border-purple-100 bg-purple-50/20">
            {{ $payments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
