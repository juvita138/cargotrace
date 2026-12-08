<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Notification;
use App\Models\Shipment;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        protected AuditService $auditService
    ) {}

    /**
     * Display the payment page for a shipment.
     */
    public function show(int $id): View
    {
        $shipment = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'currency'])
            ->findOrFail($id);

        $user = Auth::user();

        if (! $user->isCustomer()) {
            abort(403, 'Only customers can access the payment page.');
        }

        if ($shipment->user_id !== $user->id) {
            abort(403, 'You are not authorized to pay for this shipment.');
        }

        $currencies = Currency::where('is_active', true)->get();

        return view('shipments.payment', compact('shipment', 'currencies'));
    }

    /**
     * Process shipment payment with multi-currency conversion.
     */
    public function process(Request $request, int $id): RedirectResponse
    {
        $shipment = Shipment::findOrFail($id);
        $user = Auth::user();

        if (! $user->isCustomer()) {
            abort(403, 'Only customers can process payments.');
        }

        if ($shipment->user_id !== $user->id) {
            abort(403, 'You are not authorized to make this payment.');
        }

        $request->validate([
            'currency_code' => ['required', 'string', 'exists:currencies,code'],
            'payment_method' => ['nullable', 'string', 'max:100'],
        ]);

        // Prevent double payment
        if ($shipment->isPaid()) {
            return redirect()->route('shipments.show', $shipment->id)
                ->with('info', "Shipment #{$shipment->shipment_number} has already been paid.");
        }

        // Read the exchange rate directly from the database; never trust frontend input.
        $currency = Currency::where('code', $request->currency_code)
            ->where('is_active', true)
            ->firstOrFail();

        $exchangeRate = (float) $currency->exchange_rate;

        // Recalculate the converted amount in the backend.
        // The base currency is IDR: paid_amount = round(total_cost / exchange_rate, 2).
        $baseCostIdr = (float) ($shipment->total_cost ?: 15000000.00);
        $paidAmount = $currency->convertFromIdr($baseCostIdr);
        $paymentMethod = $request->input('payment_method', 'Bank Transfer (BCA/Mandiri)');

        $oldValues = [
            'payment_status' => $shipment->payment_status,
            'paid_amount' => $shipment->paid_amount,
            'currency_code' => $shipment->currency_code,
        ];

        // Persist the currency code, exchange rate, and paid amount.
        $shipment->update([
            'currency_code' => $currency->code,
            'exchange_rate' => $exchangeRate,
            'paid_amount' => $paidAmount,
            'payment_status' => Shipment::PAYMENT_PAID,
            'payment_method' => $paymentMethod,
            'paid_at' => now(),
        ]);

        // Security Audit Log
        $this->auditService->log(
            actor: $user,
            action: 'SHIPMENT_PAYMENT_PROCESSED',
            auditableType: Shipment::class,
            auditableId: $shipment->id,
            oldValues: $oldValues,
            newValues: [
                'payment_status' => Shipment::PAYMENT_PAID,
                'currency_code' => $currency->code,
                'exchange_rate' => $exchangeRate,
                'paid_amount' => $paidAmount,
                'payment_method' => $paymentMethod,
                'paid_at' => now()->toIso8601String(),
            ]
        );

        // In-app Notification for customer
        Notification::create([
            'user_id' => $shipment->user_id,
            'title' => "Payment Confirmed: #{$shipment->shipment_number}",
            'message' => "Your payment of {$currency->format($paidAmount)} ({$currency->code}) for shipment #{$shipment->shipment_number} has been verified and marked as paid.",
            'type' => 'INFO',
            'link' => route('shipments.show', $shipment->id),
            'is_read' => false,
        ]);

        $formattedPaid = $currency->format($paidAmount);
        $rateNote = $currency->code === 'IDR'
            ? 'Base Currency (IDR)'
            : "Exchange rate: 1 {$currency->code} = Rp ".number_format($exchangeRate, 0, ',', '.');

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', "Payment successful! Total paid: {$formattedPaid} ({$rateNote}). Shipment status is now PAID.");
    }
}
