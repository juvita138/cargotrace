<?php

namespace App\Http\Controllers\Web;

use App\Exceptions\InvalidStatusTransitionException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ResolveExceptionRequest;
use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Carrier;
use App\Models\Currency;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Services\ExceptionService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use App\Services\WeatherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected TrackingService $trackingService,
        protected ExceptionService $exceptionService,
        protected WeatherService $weatherService
    ) {}

    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = Shipment::with(['carrier', 'origin', 'destination', 'latestEvent'])
            ->filter($request->only([
                'search',
                'status',
                'carrier_id',
                'origin_id',
                'destination_id',
                'delay_status',
                'date_from',
                'date_to',
            ]));

        if ($user->isCustomer()) {
            $query->where('user_id', $user->id);
        }

        $sortField = in_array($request->input('sort_by'), ['expected_arrival', 'expected_departure', 'created_at', 'delay_hours'])
            ? $request->input('sort_by')
            : 'created_at';
        $sortDir = strtolower($request->input('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $shipments = $query->orderBy($sortField, $sortDir)->paginate(10)->withQueryString();

        $carriers = Carrier::where('is_active', true)->get();
        $locations = Location::all();

        return view('shipments.index', compact('shipments', 'carriers', 'locations'));
    }

    public function create(): View
    {
        $user = Auth::user();
        if (! $user->canManageShipments()) {
            abort(403, 'Unauthorized.');
        }

        $carriers = Carrier::where('is_active', true)->get();
        $locations = Location::all();
        $customers = User::where('role', 'customer')->get();

        return view('shipments.create', compact('carriers', 'locations', 'customers'));
    }

    public function store(StoreShipmentRequest $request): RedirectResponse
    {
        $shipment = $this->shipmentService->createShipment(
            $request->validated(),
            Auth::user()
        );

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', "Shipment #{$shipment->shipment_number} created successfully.");
    }

    public function show(Request $request, int $id): View
    {
        $shipment = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
            'currency',
            'items',
            'trackingEvents' => fn ($q) => $q->orderBy('event_time', 'asc'),
            'exceptions' => fn ($q) => $q->orderBy('detected_at', 'desc'),
        ])->findOrFail($id);

        $user = Auth::user();
        if ($user->isCustomer() && $shipment->user_id !== $user->id) {
            abort(403, 'You do not have access to this shipment.');
        }

        // Live Weather via WeatherService for the current/latest location point
        $latestEvent = $shipment->latestEvent;
        $weatherLat = $latestEvent?->latitude ?? $shipment->destination?->latitude;
        $weatherLon = $latestEvent?->longitude ?? $shipment->destination?->longitude;
        $weatherLocationName = $latestEvent?->location_name ?? $shipment->destination?->name;

        $weather = null;
        if ($weatherLat !== null && $weatherLon !== null) {
            $weather = $this->weatherService->getWeatherByCoordinates($weatherLat, $weatherLon);
            $weather['location_name'] = $weatherLocationName;
        }

        $locations = Location::all();
        $currencies = Currency::where('is_active', true)->get();
        $paymentBreakdown = collect();

        if ($user->isAdmin() && $shipment->isPaid()) {
            $paidAmountInIdr = $shipment->currency_code === 'IDR'
                ? (float) $shipment->paid_amount
                : (float) $shipment->paid_amount * (float) $shipment->exchange_rate;

            $paymentBreakdown = $currencies->map(function (Currency $currency) use ($shipment, $paidAmountInIdr) {
                $isPaidCurrency = $currency->code === $shipment->currency_code;
                $amount = $isPaidCurrency
                    ? (float) $shipment->paid_amount
                    : $currency->convertFromIdr($paidAmountInIdr);

                return [
                    'code' => $currency->code,
                    'name' => $currency->name,
                    'formatted_amount' => $currency->format($amount),
                    'is_paid_currency' => $isPaidCurrency,
                ];
            });
        }

        return view('shipments.show', compact('shipment', 'weather', 'locations', 'currencies', 'paymentBreakdown'));
    }

    public function edit(int $id): View
    {
        $user = Auth::user();
        if (! $user->canManageShipments()) {
            abort(403, 'Unauthorized.');
        }

        $shipment = Shipment::with('items')->findOrFail($id);
        $carriers = Carrier::where('is_active', true)->get();
        $locations = Location::all();
        $customers = User::where('role', 'customer')->get();

        return view('shipments.edit', compact('shipment', 'carriers', 'locations', 'customers'));
    }

    public function update(UpdateShipmentRequest $request, int $id): RedirectResponse
    {
        $shipment = Shipment::findOrFail($id);

        try {
            $this->shipmentService->updateShipment(
                $shipment,
                $request->validated(),
                Auth::user()
            );

            return redirect()->route('shipments.show', $shipment->id)
                ->with('success', 'Shipment updated successfully.');
        } catch (InvalidStatusTransitionException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        $user = Auth::user();
        if (! $user->isAdmin()) {
            abort(403, 'Only administrators can delete shipments.');
        }

        $shipment = Shipment::findOrFail($id);
        $this->shipmentService->deleteShipment($shipment, $user);

        return redirect()->route('shipments.index')
            ->with('success', 'Shipment deleted successfully.');
    }

    public function addTracking(StoreTrackingEventRequest $request, int $id): RedirectResponse
    {
        $shipment = Shipment::findOrFail($id);

        try {
            $this->trackingService->addTrackingEvent(
                $shipment,
                $request->validated(),
                Auth::user()
            );
        } catch (InvalidStatusTransitionException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', 'New tracking checkpoint recorded.');
    }

    public function raiseException(StoreExceptionRequest $request, int $id): RedirectResponse
    {
        $shipment = Shipment::findOrFail($id);

        $this->exceptionService->raiseException(
            $shipment,
            $request->validated(),
            Auth::user()
        );

        return redirect()->route('shipments.show', $shipment->id)
            ->with('warning', 'Operational exception logged and alert notified.');
    }

    public function resolveException(ResolveExceptionRequest $request, int $exceptionId): RedirectResponse
    {
        $exception = ShipmentException::with('shipment')->findOrFail($exceptionId);

        $this->exceptionService->resolveException(
            $exception,
            $request->validated(),
            Auth::user()
        );

        return redirect()->route('shipments.show', $exception->shipment_id)
            ->with('success', 'Exception marked as resolved.');
    }
}
