<?php

namespace App\Http\Controllers\Api;

use App\Models\Shipment;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class LiveTrackerController extends Controller
{
    /**
     * Return the latest shipment location (latitude & longitude).
     */
    public function location(): JsonResponse
    {
        $shipment = Shipment::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('updated_at', 'desc')
            ->first();

        if (! $shipment) {
            return response()->json([
                'lat' => null,
                'lng' => null,
                'message' => 'No location data available',
            ]);
        }

        return response()->json([
            'lat' => $shipment->latitude,
            'lng' => $shipment->longitude,
            'shipment_number' => $shipment->shipment_number,
        ]);
    }
}
