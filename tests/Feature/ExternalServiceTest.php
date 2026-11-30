<?php

namespace Tests\Feature;

use App\Services\WeatherService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExternalServiceTest extends TestCase
{
    public function test_weather_service_handles_successful_api_response(): void
    {
        Http::fake([
            'https://api.open-meteo.com/*' => Http::response([
                'current_weather' => [
                    'temperature' => 29.5,
                    'windspeed' => 14.2,
                    'winddirection' => 120,
                    'weathercode' => 0,
                    'is_day' => 1,
                ],
            ], 200),
        ]);

        $weatherService = app(WeatherService::class);
        $result = $weatherService->getWeatherByCoordinates(-6.1022, 106.8833);

        $this->assertTrue($result['available']);
        $this->assertEquals(29.5, $result['temperature']);
        $this->assertEquals('Clear Sky', $result['condition']);
    }

    public function test_weather_service_gracefully_falls_back_on_timeout_or_error(): void
    {
        Http::fake([
            'https://api.open-meteo.com/*' => Http::response(null, 500),
        ]);

        $weatherService = app(WeatherService::class);
        $result = $weatherService->getWeatherByCoordinates(999.0, 999.0);

        // Does NOT crash; returns fallback data structure cleanly
        $this->assertFalse($result['available']);
        $this->assertArrayHasKey('temperature', $result);
        $this->assertArrayHasKey('condition', $result);
    }
}

