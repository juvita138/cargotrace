<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationRequest;
use App\Models\Location;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function __construct(protected AuditService $auditService) {}

    public function index(Request $request): JsonResponse
    {
        $locations = Location::when($request->query('type'), function ($q, $type) {
            $q->where('type', strtoupper($type));
        })->get();

        return response()->json([
            'success' => true,
            'data' => $locations,
        ]);
    }

    public function store(LocationRequest $request): JsonResponse
    {
        $location = Location::create($request->validated());

        $this->auditService->log(
            $request->user(),
            'CREATE',
            Location::class,
            $location->id,
            null,
            $location->toArray()
        );

        return response()->json([
            'success' => true,
            'message' => 'Location created successfully.',
            'data' => $location,
        ], 201);
    }
}

