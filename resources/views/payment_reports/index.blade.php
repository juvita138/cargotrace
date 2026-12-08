@extends('layouts.app')

@section('title', 'Payment Reports - CargoTrace')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-purple-100/70 via-violet-50/80 to-fuchsia-50/60 p-6 rounded-3xl border border-purple-200/70">
        <span class="text-[11px] font-bold text-purple-700 uppercase tracking-widest">Financial Report</span>
        <h1 class="text-2xl font-black text-purple-950 mt-1">Customer Payment Report</h1>
        <p class="text-xs text-purple-800/70 mt-1">
            Total ekuivalen dihitung dari nominal dan kurs yang tercatat saat transaksi.
            Konversi ke mata uang lain menggunakan kurs database saat ini.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-purple-100 shadow-sm">
            <span class="text-[10px] font-bold text-purple-500 uppercase tracking-wider">Total Ekuivalen IDR</span>
            <p class="text-xl font-black text-purple-950 mt-2">Rp {{ number_format($totalPaidIdr, 0, ',', '.') }}</p>
            <p class="text-[10px] text-purple-500 mt-1">{{ $paymentCount }} transaksi lunas</p>
        </div>
        @foreach($equivalents as $equivalent)
        <div class="bg-white p-5 rounded-3xl border border-purple-100 shadow-sm">
            <span class="text-[10px] font-bold text-purple-500 uppercase tracking-wider">{{ $equivalent['name'] }}</span>
            <p class="text-xl font-black text-purple-950 mt-2">{{ $equivalent['formatted_total'] }}</p>
            <p class="text-[10px] text-purple-500 mt-1">Ekuivalen {{ $equivalent['code'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="bg-white rounded-3xl border border-purple-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-purple-100">
            <h2 class="text-sm font-black text-purple-950">Total berdasarkan mata uang pembayaran</h2>
            <p class="text-[11px] text-purple-500 mt-1">Jumlah aktual yang dibayar customer, dikelompokkan menurut mata uang transaksi.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-purple-50/70 text-purple-800 uppercase text-[10px]">
                    <tr>
                        <th class="py-3 px-5">Mata uang</th>
                        <th class="py-3 px-5">Jumlah transaksi</th>
                        <th class="py-3 px-5 text-right">Total aktual dibayar</th>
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
                        <td colspan="3" class="py-8 px-5 text-center text-purple-400">Belum ada pembayaran customer.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-purple-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-purple-100">
            <h2 class="text-sm font-black text-purple-950">Riwayat Pembayaran</h2>
            <p class="text-[11px] text-purple-500 mt-1">Nominal aktual dan ekuivalen IDR per shipment.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-purple-50/70 text-purple-800 uppercase text-[10px]">
                    <tr>
                        <th class="py-3 px-5">Customer</th>
                        <th class="py-3 px-5">Shipment</th>
                        <th class="py-3 px-5">Dibayar</th>
                        <th class="py-3 px-5 text-right">Ekuivalen IDR</th>
                        <th class="py-3 px-5">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-50">
                    @forelse($payments as $payment)
                    <tr>
                        <td class="py-3 px-5">
                            <span class="font-bold text-purple-950">{{ $payment->customer?->name ?? 'Customer tidak tersedia' }}</span>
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
                        <td colspan="5" class="py-8 px-5 text-center text-purple-400">Belum ada riwayat pembayaran.</td>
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
