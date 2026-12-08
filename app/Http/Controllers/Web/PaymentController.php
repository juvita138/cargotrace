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
            abort(403, 'Halaman pembayaran hanya dapat diakses oleh customer.');
        }

        if ($shipment->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk pembayaran pengiriman ini.');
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
            abort(403, 'Pembayaran hanya dapat diproses oleh customer.');
        }

        if ($shipment->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki otorisasi untuk melakukan pembayaran ini.');
        }

        $request->validate([
            'currency_code' => ['required', 'string', 'exists:currencies,code'],
            'payment_method' => ['nullable', 'string', 'max:100'],
        ]);

        // Prevent double payment
        if ($shipment->isPaid()) {
            return redirect()->route('shipments.show', $shipment->id)
                ->with('info', "Pengiriman #{$shipment->shipment_number} sudah lunas terbayar sebelumnya.");
        }

        // Rule 3: Ambil exchange_rate mata uang langsung dari database (jangan percaya frontend)
        $currency = Currency::where('code', $request->currency_code)
            ->where('is_active', true)
            ->firstOrFail();

        $exchangeRate = (float) $currency->exchange_rate;

        // Rule 3: Hitung ulang nominal konversi di backend controller
        // Base currency adalah IDR: paid_amount = round(total_cost / exchange_rate, 2)
        $baseCostIdr = (float) ($shipment->total_cost ?: 15000000.00);
        $paidAmount = $currency->convertFromIdr($baseCostIdr);
        $paymentMethod = $request->input('payment_method', 'Bank Transfer (BCA/Mandiri)');

        $oldValues = [
            'payment_status' => $shipment->payment_status,
            'paid_amount' => $shipment->paid_amount,
            'currency_code' => $shipment->currency_code,
        ];

        // Rule 3: Simpan currency_code, exchange_rate, dan paid_amount ke database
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
            'title' => "Pembayaran Terkonfirmasi: #{$shipment->shipment_number}",
            'message' => "Pembayaran sebesar {$currency->format($paidAmount)} ({$currency->code}) untuk pengiriman #{$shipment->shipment_number} telah berhasil diverifikasi dan lunas.",
            'type' => 'INFO',
            'link' => route('shipments.show', $shipment->id),
            'is_read' => false,
        ]);

        $formattedPaid = $currency->format($paidAmount);
        $rateNote = $currency->code === 'IDR'
            ? 'Mata Uang Dasar (IDR)'
            : "Kurs: 1 {$currency->code} = Rp ".number_format($exchangeRate, 0, ',', '.');

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', "Pembayaran berhasil! Total terbayar: {$formattedPaid} ({$rateNote}). Status pengiriman kini LUNAS.");
    }
}
