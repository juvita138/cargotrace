<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\InvalidStatusTransitionException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Shipment;
use App\Services\ExceptionService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected TrackingService $trackingService,
        protected ExceptionService $exceptionService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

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

        // Role-based scoping: customers can ONLY access their own shipments
        if ($user->isCustomer()) {
            $query->where('user_id', $user->id);
        }

        $perPage = min((int) $request->input('per_page', 15), 100);
        $sortField = in_array($request->input('sort_by'), ['expected_arrival', 'expected_departure', 'created_at', 'delay_hours'])
            ? $request->input('sort_by')
            : 'created_at';
        $sortDir = strtolower($request->input('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $shipments = $query->orderBy($sortField, $sortDir)->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $shipments->items(),
            'meta' => [
                'current_page' => $shipments->currentPage(),
                'last_page' => $shipments->lastPage(),
                'per_page' => $shipments->perPage(),
                'total' => $shipments->total(),
            ],
        ]);
    }

    public function store(StoreShipmentRequest $request): JsonResponse
    {
        $shipment = $this->shipmentService->createShipment(
            $request->validated(),
            $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Shipment successfully created.',
            'data' => $shipment,
        ], 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::with([
            'customer:id,name,email,company,phone',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents' => fn ($q) => $q->orderBy('event_time', 'asc'),
            'exceptions' => fn ($q) => $q->orderBy('detected_at', 'desc'),
        ])->find($id);

        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        $user = $request->user();
        if ($user->isCustomer() && $shipment->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. You do not have permission to view this shipment.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $shipment,
        ]);
    }

    public function update(UpdateShipmentRequest $request, int $id): JsonResponse
    {
        $shipment = Shipment::find($id);

        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        $user = $request->user();
        if (! $user->canManageShipments()) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Operator or Admin privilege required.',
            ], 403);
        }

        try {
            $updated = $this->shipmentService->updateShipment(
                $shipment,
                $request->validated(),
                $user
            );

            return response()->json([
                'success' => true,
                'message' => 'Shipment updated successfully.',
                'data' => $updated,
            ]);
        } catch (InvalidStatusTransitionException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::find($id);

        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        $user = $request->user();
        if (! $user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Administrator privilege required to delete shipments.',
            ], 403);
        }

        $this->shipmentService->deleteShipment($shipment, $user);

        return response()->json([
            'success' => true,
            'message' => 'Shipment deleted successfully.',
        ]);
    }

    public function tracking(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::find($id);

        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        $user = $request->user();
        if ($user->isCustomer() && $shipment->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. You do not have access to this shipment tracking history.',
            ], 403);
        }

        $events = $shipment->trackingEvents()
            ->with(['location', 'creator:id,name,role'])
            ->orderBy('event_time', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $events,
        ]);
    }

    public function storeTracking(StoreTrackingEventRequest $request, int $id): JsonResponse
    {
        $shipment = Shipment::find($id);

        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        $user = $request->user();
        if (! $user->canManageShipments()) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Operator or Admin privilege required.',
            ], 403);
        }

        try {
            $event = $this->trackingService->addTrackingEvent(
                $shipment,
                $request->validated(),
                $user
            );
        } catch (InvalidStatusTransitionException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tracking event registered successfully.',
            'data' => $event,
        ], 201);
    }

    public function exceptions(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::find($id);

        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        $user = $request->user();
        if ($user->isCustomer() && $shipment->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden.',
            ], 403);
        }

        $exceptions = $shipment->exceptions()
            ->with(['resolver:id,name'])
            ->orderBy('detected_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $exceptions,
        ]);
    }

    public function storeException(StoreExceptionRequest $request, int $id): JsonResponse
    {
        $shipment = Shipment::find($id);

        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        $user = $request->user();
        if (! $user->canManageShipments()) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Operator or Admin privilege required.',
            ], 403);
        }

        $exception = $this->exceptionService->raiseException(
            $shipment,
            $request->validated(),
            $user
        );

        return response()->json([
            'success' => true,
            'message' => 'Exception logged and alert triggered.',
            'data' => $exception,
        ], 201);
    }
}
