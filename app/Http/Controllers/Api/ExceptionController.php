<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResolveExceptionRequest;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExceptionController extends Controller
{
    public function __construct(protected ExceptionService $exceptionService) {}

    public function update(ResolveExceptionRequest $request, int $id): JsonResponse
    {
        $exception = ShipmentException::with('shipment')->find($id);

        if (!$exception) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment exception not found.',
            ], 404);
        }

        $user = $request->user();
        if (!$user->canManageShipments()) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Operator or Admin privilege required.',
            ], 403);
        }

        $resolved = $this->exceptionService->resolveException(
            $exception,
            $request->validated(),
            $user
        );

        return response()->json([
            'success' => true,
            'message' => 'Shipment exception marked as resolved.',
            'data' => $resolved,
        ]);
    }
}

