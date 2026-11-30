<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CarrierRequest;
use App\Models\Carrier;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CarrierController extends Controller
{
    public function __construct(protected AuditService $auditService) {}

    public function index(Request $request): JsonResponse
    {
        $carriers = Carrier::when($request->boolean('active_only', true), function ($q) {
            $q->where('is_active', true);
        })->get();

        return response()->json([
            'success' => true,
            'data' => $carriers,
        ]);
    }

    public function store(CarrierRequest $request): JsonResponse
    {
        $carrier = Carrier::create($request->validated());

        $this->auditService->log(
            $request->user(),
            'CREATE',
            Carrier::class,
            $carrier->id,
            null,
            $carrier->toArray()
        );

        return response()->json([
            'success' => true,
            'message' => 'Carrier created successfully.',
            'data' => $carrier,
        ], 201);
    }
}

