@extends('layouts.app')

@section('title', "Pembayaran Kargo #{$shipment->shipment_number} - Multi-Currency")

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center space-x-2 text-xs text-purple-700">
        <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
        <span>&rsaquo;</span>
        <a href="{{ route('shipments.index') }}" class="hover:underline">Shipments</a>
        <span>&rsaquo;</span>
        <a href="{{ route('shipments.show', $shipment->id) }}" class="hover:underline">#{{ $shipment->shipment_number }}</a>
        <span>&rsaquo;</span>
        <span class="font-bold text-purple-950">Pembayaran Multi-Currency</span>
    </div>

    <!-- Header Banner Pastel Theme -->
    <div class="bg-gradient-to-r from-purple-100/80 via-violet-50/90 to-fuchsia-50/70 p-6 sm:p-8 rounded-3xl border border-purple-200/80 shadow-sm shadow-purple-900/5">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-purple-500 animate-pulse"></span>
                    <span class="text-[11px] font-bold text-purple-700 uppercase tracking-widest">Multi-Currency Payment Portal</span>
                </div>
                <h1 class="text-2xl font-black text-purple-950 tracking-tight mt-1">Pembayaran Tagihan Pengiriman</h1>
                <p class="text-xs text-purple-800/80 mt-1">
                    Pilih mata uang pembayaran sesuai preferensi Anda. Kurs terkonversi secara otomatis dan real-time.
                </p>
            </div>
            <div class="text-right">
                <span class="text-[10px] font-bold uppercase tracking-wider text-purple-500 block">Nomor Resi / BL</span>
                <span class="text-lg font-black text-purple-950 font-mono">{{ $shipment->shipment_number }}</span>
                @if($shipment->reference_number)
                <div class="text-xs text-purple-600 font-mono">Ref: {{ $shipment->reference_number }}</div>
                @endif
            </div>
        </div>
    </div>

    @if($shipment->isPaid())
    <!-- Already Paid Alert -->
    <div class="bg-emerald-50 border border-emerald-200 p-6 rounded-3xl shadow-sm">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center text-2xl font-bold">
                &#10003;
            </div>
            <div>
                <h2 class="text-base font-bold text-emerald-950">Pengiriman Ini Telah Lunas Terbayar</h2>
                <p class="text-xs text-emerald-800/80 mt-0.5">
                    Pembayaran sebesar <strong>{{ $shipment->currency_code }} {{ number_format($shipment->paid_amount, 2) }}</strong> 
                    (Kurs: 1 {{ $shipment->currency_code }} = Rp {{ number_format($shipment->exchange_rate, 0, ',', '.') }}) 
                    telah tercatat pada {{ $shipment->paid_at?->format('d M Y H:i') }}.
                </p>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-emerald-100 flex justify-end">
            <a href="{{ route('shipments.show', $shipment->id) }}" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm">
                Kembali ke Detail Pengiriman &rarr;
            </a>
        </div>
    </div>
    @else

    <!-- Payment Layout: 2 Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left Column: Consignment Breakdown & Tariff Details (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Consignment Summary Card -->
            <div class="bg-white p-6 rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-purple-100">
                    <h2 class="text-xs font-bold text-purple-950 uppercase tracking-wider">Rincian Pengiriman</h2>
                    <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-800 border border-purple-200">
                        {{ $shipment->current_status }}
                    </span>
                </div>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-purple-400 block">Klien / Customer</span>
                        <span class="font-bold text-purple-950 text-sm">{{ $shipment->customer?->name }}</span>
                        <div class="text-[11px] text-purple-600">{{ $shipment->customer?->company ?? 'Direct Client' }}</div>
                    </div>

                    <div class="pt-2 border-t border-purple-50">
                        <span class="text-[10px] uppercase font-bold text-purple-400 block">Rute Pelayaran / Penerbangan</span>
                        <div class="font-bold text-purple-950 mt-0.5 flex items-center">
                            <span>{{ $shipment->origin?->name }}</span>
                            <span class="mx-1.5 text-purple-400">&rarr;</span>
                            <span>{{ $shipment->destination?->name }}</span>
                        </div>
                        <div class="text-[11px] text-purple-600 mt-0.5">Carrier: <strong>{{ $shipment->carrier?->name }}</strong> ({{ $shipment->carrier?->mode }})</div>
                    </div>

                    <div class="pt-2 border-t border-purple-50 grid grid-cols-2 gap-2 text-xs">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-purple-400 block">Total Bobot</span>
                            <span class="font-bold text-purple-950">{{ number_format($shipment->weight_kg) }} kg</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-purple-400 block">Volume Kargo</span>
                            <span class="font-bold text-purple-950">{{ number_format($shipment->volume_cbm, 2) }} CBM</span>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-purple-50">
                        <span class="text-[10px] uppercase font-bold text-purple-400 block">Jenis Kargo</span>
                        <span class="font-medium text-purple-950">{{ $shipment->cargo_type }}</span>
                    </div>
                </div>
            </div>

            <!-- Base IDR Cost Overview Card -->
            <div class="bg-gradient-to-br from-purple-50/50 to-white p-6 rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-purple-600">Tarif Dasar Pengiriman</span>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-purple-200/80 text-purple-900">Base Currency</span>
                </div>
                <div>
                    <span class="text-2xl font-black text-purple-950 block tracking-tight">
                        Rp {{ number_format($shipment->total_cost ?: 15000000, 0, ',', '.') }}
                    </span>
                    <span class="text-[11px] text-purple-700/70">Mata uang dasar penetapan biaya logistik CargoTrace adalah Rupiah (IDR).</span>
                </div>
            </div>
        </div>

        <!-- Right Column: Interactive Multi-Currency Payment Form (7 cols) -->
        <div class="lg:col-span-7">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-purple-200/80 shadow-md shadow-purple-950/5 space-y-6">
                <div>
                    <h2 class="text-base font-black text-purple-950 tracking-tight">Formulir Pembayaran Multi-Mata Uang</h2>
                    <p class="text-xs text-purple-700/70 mt-0.5">
                        Pilih mata uang yang diinginkan di bawah. Nominal yang harus dibayar akan terkonversi secara otomatis tanpa reload halaman.
                    </p>
                </div>

                <form method="POST" action="{{ route('shipments.payment.process', $shipment->id) }}" id="paymentForm" class="space-y-5 text-xs">
                    @csrf

                    <!-- 1. Dropdown Pilihan Mata Uang (Rule 2) -->
                    <div>
                        <label for="currencySelector" class="block font-bold text-purple-900 uppercase tracking-wider mb-1.5">
                            Pilih Mata Uang Pembayaran <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="currencySelector" name="currency_code" required
                                class="w-full text-xs font-bold px-4 py-3 bg-purple-50/30 border-2 border-purple-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 text-purple-950 transition appearance-none cursor-pointer">
                                @foreach($currencies as $c)
                                <option value="{{ $c->code }}" 
                                    data-rate="{{ $c->exchange_rate }}" 
                                    data-symbol="{{ $c->symbol }}"
                                    data-name="{{ $c->name }}"
                                    {{ $c->code === 'IDR' ? 'selected' : '' }}>
                                    {{ $c->code }} - {{ $c->name }} (Simbol: {{ $c->symbol }})
                                </option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-purple-600 font-bold">
                                &#9662;
                            </div>
                        </div>
                        <p class="text-[11px] text-purple-600 mt-1">
                            Tersedia: IDR (Rupiah), USD (Dolar AS), SGD (Dolar Singapura), MYR (Ringgit Malaysia).
                        </p>
                    </div>

                    <!-- 2. Live Converted Amount Box (Rule 2: Realtime Conversion Without Reload) -->
                    <div class="bg-gradient-to-br from-violet-100/60 via-purple-50 to-fuchsia-50/40 p-6 rounded-2xl border-2 border-purple-200 shadow-sm relative overflow-hidden transition-all duration-300" id="liveAmountCard">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700">Total Nominal Pembayaran</span>
                            <span id="rateBadge" class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-purple-200 text-purple-900 border border-purple-300">
                                Kurs: 1 IDR = 1 IDR
                            </span>
                        </div>

                        <!-- Big Converted Number -->
                        <div class="flex items-baseline space-x-2 my-1">
                            <span id="currencySymbol" class="text-xl sm:text-2xl font-black text-purple-700">Rp</span>
                            <span id="convertedAmount" class="text-3xl sm:text-4xl font-black text-purple-950 tracking-tight transition-all duration-200">
                                {{ number_format($shipment->total_cost ?: 15000000, 0, ',', '.') }}
                            </span>
                            <span id="currencyCodeDisplay" class="text-xs font-bold text-purple-800 bg-purple-200/60 px-2 py-0.5 rounded-full">
                                IDR
                            </span>
                        </div>

                        <!-- Calculation Breakdown Formula -->
                        <div class="mt-3 pt-3 border-t border-purple-200/70 text-[11px] text-purple-900 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                            <div>
                                <span class="text-purple-600 font-medium">Rumus Konversi:</span>
                                <span id="formulaText" class="font-mono font-bold text-purple-950">
                                    Rp {{ number_format($shipment->total_cost ?: 15000000, 0, ',', '.') }} &divide; 1 = Rp {{ number_format($shipment->total_cost ?: 15000000, 0, ',', '.') }}
                                </span>
                            </div>
                            <span class="text-emerald-700 font-bold flex items-center">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block mr-1"></span>
                                Live Kurs Database
                            </span>
                        </div>
                    </div>

                    <!-- 3. Metode Pembayaran -->
                    <div>
                        <label class="block font-bold text-purple-900 uppercase tracking-wider mb-2">
                            Pilih Metode Pembayaran
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="relative flex items-center p-3 border-2 border-purple-200 hover:border-purple-400 rounded-2xl cursor-pointer bg-white transition has-[:checked]:border-purple-600 has-[:checked]:bg-purple-50/50">
                                <input type="radio" name="payment_method" value="Bank Transfer (BCA/Mandiri/BNI)" checked class="text-purple-600 focus:ring-purple-500 mr-3">
                                <div>
                                    <div class="font-bold text-purple-950 text-xs">Bank Transfer</div>
                                    <div class="text-[10px] text-purple-600">BCA, Mandiri, BNI, BRI</div>
                                </div>
                            </label>

                            <label class="relative flex items-center p-3 border-2 border-purple-200 hover:border-purple-400 rounded-2xl cursor-pointer bg-white transition has-[:checked]:border-purple-600 has-[:checked]:bg-purple-50/50">
                                <input type="radio" name="payment_method" value="Virtual Account (Auto Verify)" class="text-purple-600 focus:ring-purple-500 mr-3">
                                <div>
                                    <div class="font-bold text-purple-950 text-xs">Virtual Account</div>
                                    <div class="text-[10px] text-purple-600">Verifikasi Otomatis 24/7</div>
                                </div>
                            </label>

                            <label class="relative flex items-center p-3 border-2 border-purple-200 hover:border-purple-400 rounded-2xl cursor-pointer bg-white transition has-[:checked]:border-purple-600 has-[:checked]:bg-purple-50/50">
                                <input type="radio" name="payment_method" value="Credit Card / Corporate Card" class="text-purple-600 focus:ring-purple-500 mr-3">
                                <div>
                                    <div class="font-bold text-purple-950 text-xs">Kartu Kredit / Korporat</div>
                                    <div class="text-[10px] text-purple-600">Visa, MasterCard, JCB</div>
                                </div>
                            </label>

                            <label class="relative flex items-center p-3 border-2 border-purple-200 hover:border-purple-400 rounded-2xl cursor-pointer bg-white transition has-[:checked]:border-purple-600 has-[:checked]:bg-purple-50/50">
                                <input type="radio" name="payment_method" value="International Wire Transfer / SWIFT" class="text-purple-600 focus:ring-purple-500 mr-3">
                                <div>
                                    <div class="font-bold text-purple-950 text-xs">International Wire</div>
                                    <div class="text-[10px] text-purple-600">Cross-Border FX Clearing</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Security & Terms Note -->
                    <div class="p-3.5 bg-purple-50/40 rounded-2xl border border-purple-100 text-[11px] text-purple-800 leading-relaxed">
                        <strong>🛡️ Keamanan Transaksi:</strong> Kurs yang Anda lihat diambil langsung dari sistem database terintegrasi CargoTrace. Saat Anda menekan tombol bayar, backend kami akan memvalidasi ulang kurs secara aman.
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <a href="{{ route('shipments.show', $shipment->id) }}" class="px-5 py-3 rounded-2xl border border-purple-200 bg-white hover:bg-purple-50 text-purple-800 font-bold text-center transition">
                            &larr; Batalkan &amp; Kembali
                        </a>

                        <button type="submit" id="submitPaymentBtn"
                            class="px-8 py-3.5 rounded-2xl font-black text-white bg-gradient-to-r from-purple-600 via-violet-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 shadow-lg shadow-purple-400/40 transition-all hover:scale-[1.02] flex items-center justify-center space-x-2">
                            <span>Konfirmasi &amp; Bayar</span>
                            <span id="btnAmountPreview" class="bg-white/20 px-2 py-0.5 rounded-lg text-xs font-mono">
                                Rp {{ number_format($shipment->total_cost ?: 15000000, 0, ',', '.') }}
                            </span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const baseCostIdr = {{ (float) ($shipment->total_cost ?: 15000000) }};
        const currencySelect = document.getElementById('currencySelector');
        const symbolDisplay = document.getElementById('currencySymbol');
        const amountDisplay = document.getElementById('convertedAmount');
        const codeDisplay = document.getElementById('currencyCodeDisplay');
        const rateBadge = document.getElementById('rateBadge');
        const formulaDisplay = document.getElementById('formulaText');
        const btnAmountPreview = document.getElementById('btnAmountPreview');
        const liveAmountCard = document.getElementById('liveAmountCard');

        if (!currencySelect) return;

        // Number formatter helper
        function formatNumber(num, code) {
            if (code === 'IDR') {
                return Math.round(num).toLocaleString('id-ID');
            }
            return num.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        // Format Rupiah helper
        function formatIdr(num) {
            return 'Rp ' + Math.round(num).toLocaleString('id-ID');
        }

        // Live Multi-Currency Conversion Logic (Rule 2)
        function updateConversion() {
            const selectedOption = currencySelect.options[currencySelect.selectedIndex];
            if (!selectedOption) return;

            const code = selectedOption.value;
            const rate = parseFloat(selectedOption.getAttribute('data-rate')) || 1.0;
            const symbol = selectedOption.getAttribute('data-symbol') || '';
            const name = selectedOption.getAttribute('data-name') || '';

            // Hitung nominal konversi secara otomatis
            let convertedVal = 0;
            if (rate > 0) {
                convertedVal = baseCostIdr / rate;
            } else {
                convertedVal = baseCostIdr;
            }

            const formattedConverted = formatNumber(convertedVal, code);

            // Update UI elements without reload
            symbolDisplay.textContent = symbol;
            amountDisplay.textContent = formattedConverted;
            codeDisplay.textContent = code;

            if (code === 'IDR') {
                rateBadge.textContent = 'Mata Uang Dasar (IDR)';
                rateBadge.className = 'text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-purple-200 text-purple-900 border border-purple-300';
                formulaDisplay.textContent = `${formatIdr(baseCostIdr)} ÷ 1 = ${symbol} ${formattedConverted}`;
            } else {
                rateBadge.textContent = `Kurs: 1 ${code} = ${formatIdr(rate)}`;
                rateBadge.className = 'text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-violet-200 text-violet-950 border border-violet-300';
                formulaDisplay.textContent = `${formatIdr(baseCostIdr)} ÷ ${rate.toLocaleString('id-ID')} = ${symbol} ${formattedConverted}`;
            }

            btnAmountPreview.textContent = `${symbol} ${formattedConverted} ${code}`;

            // Subtle visual feedback pulse
            amountDisplay.classList.add('scale-105', 'text-violet-700');
            setTimeout(() => {
                amountDisplay.classList.remove('scale-105', 'text-violet-700');
            }, 180);
        }

        // Attach event listener to currency dropdown
        currencySelect.addEventListener('change', updateConversion);

        // Run once on load to ensure sync
        updateConversion();
    });
</script>
@endpush
@endsection
