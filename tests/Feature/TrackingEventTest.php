<?php

namespace Tests\Feature;

use App\Exceptions\InvalidStatusTransitionException;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\TrackingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingEventTest extends TestCase
{
    use RefreshDatabase;

    protected User $operator;

    protected User $customer;

    protected Shipment $shipment;

    protected TrackingService $trackingService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->trackingService = app(TrackingService::class);

        $this->operator = User::factory()->create(['role' => 'operator']);
        $this->customer = User::factory()->create(['role' => 'customer']);

        $carrier = Carrier::create(['name' => 'DHL', 'code' => 'DHLA', 'mode' => 'AIR']);
        $origin = Location::create(['name' => 'CGK', 'code' => 'IDCGK', 'city' => 'Jakarta', 'country' => 'ID', 'latitude' => -6.12, 'longitude' => 106.65, 'type' => 'AIRPORT']);
        $dest = Location::create(['name' => 'FRA', 'code' => 'DEFRA', 'city' => 'Frankfurt', 'country' => 'DE', 'latitude' => 50.03, 'longitude' => 8.56, 'type' => 'AIRPORT']);

        $this->shipment = Shipment::create([
            'shipment_number' => 'CT-TRK-001',
            'user_id' => $this->customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $dest->id,
            'cargo_type' => 'Electronics',
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(2),
            'estimated_arrival' => now()->addDays(2),
            'current_status' => Shipment::STATUS_CREATED,
        ]);
    }

    public function test_add_tracking_event_does_not_overwrite_previous_events(): void
    {
        $event1 = $this->trackingService->addTrackingEvent($this->shipment, [
            'status' => 'CREATED',
            'event_time' => now()->subHours(5),
            'location_name' => 'Warehouse Jakarta',
            'latitude' => -6.12,
            'longitude' => 106.65,
            'description' => 'Initial check-in',
        ], $this->operator);

        $event2 = $this->trackingService->addTrackingEvent($this->shipment, [
            'status' => 'BOOKED',
            'event_time' => now(),
            'location_name' => 'Hub Singapore',
            'latitude' => 1.26,
            'longitude' => 103.82,
            'description' => 'Booking confirmed at the hub',
        ], $this->operator);

        $this->assertDatabaseCount('tracking_events', 2);
        $this->assertDatabaseHas('tracking_events', ['id' => $event1->id, 'description' => 'Initial check-in']);
        $this->assertDatabaseHas('tracking_events', ['id' => $event2->id, 'description' => 'Booking confirmed at the hub']);
        $this->assertEquals(Shipment::STATUS_BOOKED, $this->shipment->fresh()->current_status);
    }

    public function test_adding_tracking_event_notifies_customer(): void
    {
        $this->trackingService->addTrackingEvent($this->shipment, [
            'status' => 'BOOKED',
            'event_time' => now(),
            'location_name' => 'Booking Desk',
            'description' => 'Cargo booking accepted',
        ], $this->operator);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->customer->id,
            'type' => 'STATUS_CHANGE',
        ]);
    }

    public function test_invalid_tracking_transition_is_rejected_and_audited(): void
    {
        try {
            $this->trackingService->addTrackingEvent($this->shipment, [
                'status' => Shipment::STATUS_IN_TRANSIT,
                'location_name' => 'Hub Singapore',
                'description' => 'Attempted to skip lifecycle milestones',
            ], $this->operator);
            $this->fail('A shipment cannot skip directly from CREATED to IN_TRANSIT.');
        } catch (InvalidStatusTransitionException) {
            $this->assertDatabaseCount('tracking_events', 0);
            $this->assertDatabaseHas('audit_logs', [
                'action' => 'STATUS_TRANSITION_REJECTED',
                'auditable_type' => Shipment::class,
                'auditable_id' => $this->shipment->id,
            ]);
        }
    }
}
