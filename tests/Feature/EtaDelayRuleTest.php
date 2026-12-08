<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\EtaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EtaDelayRuleTest extends TestCase
{
    use RefreshDatabase;

    protected EtaService $etaService;

    protected Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->etaService = app(EtaService::class);

        $user = User::factory()->create();
        $carrier = Carrier::create(['name' => 'MSC', 'code' => 'MSCU', 'mode' => 'SEA']);
        $loc1 = Location::create(['name' => 'Loc A', 'code' => 'LOCA', 'city' => 'City A', 'country' => 'ID', 'latitude' => 0, 'longitude' => 0, 'type' => 'PORT']);
        $loc2 = Location::create(['name' => 'Loc B', 'code' => 'LOCB', 'city' => 'City B', 'country' => 'SG', 'latitude' => 1, 'longitude' => 103, 'type' => 'PORT']);

        $this->shipment = new Shipment([
            'shipment_number' => 'CT-TEST-001',
            'user_id' => $user->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $loc1->id,
            'destination_id' => $loc2->id,
            'cargo_type' => 'Test Cargo',
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(5),
            'estimated_arrival' => now()->addDays(5),
            'current_status' => 'CREATED',
        ]);
    }

    public function test_shipment_on_time_when_estimated_equals_expected(): void
    {
        $this->shipment->expected_arrival = Carbon::parse('2026-11-25 12:00:00');
        $this->shipment->estimated_arrival = Carbon::parse('2026-11-25 12:00:00');

        $result = $this->etaService->evaluateDelay($this->shipment);

        $this->assertEquals(Shipment::DELAY_ON_TIME, $result['delay_status']);
        $this->assertEquals(0, $result['delay_hours']);
        $this->assertEquals('NONE', $result['delay_severity']);
    }

    public function test_low_severity_delay_between_1_and_6_hours(): void
    {
        $this->shipment->expected_arrival = Carbon::parse('2026-11-25 12:00:00');
        $this->shipment->estimated_arrival = Carbon::parse('2026-11-25 16:00:00'); // 4 hours delay

        $result = $this->etaService->evaluateDelay($this->shipment);

        $this->assertEquals(Shipment::DELAY_DELAYED, $result['delay_status']);
        $this->assertEquals(4, $result['delay_hours']);
        $this->assertEquals('LOW', $result['delay_severity']);
    }

    public function test_fractional_delay_is_rounded_to_the_nearest_hour(): void
    {
        $this->shipment->expected_arrival = Carbon::parse('2026-11-25 12:00:00');
        $this->shipment->estimated_arrival = Carbon::parse('2026-11-25 13:30:00');

        $result = $this->etaService->evaluateDelay($this->shipment);

        $this->assertEquals(2, $result['delay_hours']);
        $this->assertEquals('LOW', $result['delay_severity']);
    }

    public function test_medium_severity_delay_between_7_and_24_hours(): void
    {
        $this->shipment->expected_arrival = Carbon::parse('2026-11-25 12:00:00');
        $this->shipment->estimated_arrival = Carbon::parse('2026-11-26 02:00:00'); // 14 hours delay (Group A scenario)

        $result = $this->etaService->evaluateDelay($this->shipment);

        $this->assertEquals(Shipment::DELAY_DELAYED, $result['delay_status']);
        $this->assertEquals(14, $result['delay_hours']);
        $this->assertEquals('MEDIUM', $result['delay_severity']);
    }

    public function test_high_severity_delay_above_24_hours(): void
    {
        $this->shipment->expected_arrival = Carbon::parse('2026-11-25 12:00:00');
        $this->shipment->estimated_arrival = Carbon::parse('2026-11-26 14:00:00'); // 26 hours delay (Group B scenario)

        $result = $this->etaService->evaluateDelay($this->shipment);

        $this->assertEquals(Shipment::DELAY_DELAYED, $result['delay_status']);
        $this->assertEquals(26, $result['delay_hours']);
        $this->assertEquals('HIGH', $result['delay_severity']);
    }

    public function test_custom_scenario_threshold_evaluation(): void
    {
        // Custom scenario: threshold is 12 hours (Group A)
        $this->shipment->expected_arrival = Carbon::parse('2026-11-25 12:00:00');
        $this->shipment->estimated_arrival = Carbon::parse('2026-11-26 03:00:00'); // 15 hours delay

        $result = $this->etaService->evaluateDelay($this->shipment, 12);

        $this->assertEquals(Shipment::DELAY_DELAYED, $result['delay_status']);
        $this->assertEquals(15, $result['delay_hours']);
        $this->assertEquals('HIGH', $result['delay_severity']); // Exceeds custom 12h threshold!
    }
}
