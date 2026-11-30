<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\WeatherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function __construct(protected WeatherService $weatherService) {}

    public function current(Request $request): JsonResponse
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $weather = $this->weatherService->getWeatherByCoordinates(
            (float) $request->input('latitude'),
            (float) $request->input('longitude')
        );

        return response()->json([
            'success' => true,
            'data' => $weather,
        ]);
    }
}

