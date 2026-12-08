<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Shipment;
use Illuminate\View\View;

class PaymentReportController extends Controller
{
    public function index(): View
    {
        $paidShipments = Shipment::query()
            ->where('payment_status', Shipment::PAYMENT_PAID);

        $totalPaidIdr = (float) ((clone $paidShipments)
            ->selectRaw(
                "COALESCE(SUM(CASE WHEN currency_code = 'IDR' THEN COALESCE(paid_amount, total_cost, 0) ELSE COALESCE(paid_amount, 0) * COALESCE(exchange_rate, 0) END), 0) as total"
            )
            ->value('total') ?? 0);

        $paymentCount = (clone $paidShipments)->count();
        $allCurrencies = Currency::all()->keyBy('code');
        $currencies = $allCurrencies
            ->where('is_active', true)
            ->sortBy('code')
            ->values();
        $equivalents = $currencies->map(fn (Currency $currency) => [
            'code' => $currency->code,
            'name' => $currency->name,
            'formatted_total' => $currency->format($currency->convertFromIdr($totalPaidIdr)),
        ]);

        $paidByCurrency = (clone $paidShipments)
            ->selectRaw('currency_code, COUNT(*) as payment_count, SUM(paid_amount) as total_amount')
            ->groupBy('currency_code')
            ->orderBy('currency_code')
            ->get()
            ->map(function ($currencyTotal) use ($allCurrencies) {
                $currency = $allCurrencies->get($currencyTotal->currency_code);
                $currencyTotal->formatted_total = $currency
                    ? $currency->format((float) $currencyTotal->total_amount)
                    : number_format((float) $currencyTotal->total_amount, 2, '.', ',').' '.$currencyTotal->currency_code;

                return $currencyTotal;
            });

        $payments = Shipment::with(['customer', 'currency'])
            ->where('payment_status', Shipment::PAYMENT_PAID)
            ->select('shipments.*')
            ->selectRaw(
                "CASE WHEN currency_code = 'IDR' THEN COALESCE(paid_amount, total_cost, 0) ELSE COALESCE(paid_amount, 0) * COALESCE(exchange_rate, 0) END as paid_amount_idr"
            )
            ->orderByDesc('paid_at')
            ->paginate(15);

        return view('payment_reports.index', compact(
            'totalPaidIdr',
            'paymentCount',
            'equivalents',
            'paidByCurrency',
            'payments'
        ));
    }
}
