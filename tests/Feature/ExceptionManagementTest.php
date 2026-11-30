<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Services\ExceptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExceptionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $operator;
    protected User $customer;
    protected Shipment $shipment;
    protected ExceptionService $exceptionService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->exceptionService = app(ExceptionService::class);

        $this->operator = User::factory()->create(['role' => 'operator']);
        $this->customer = User::factory()->create(['role' => 'customer']);

        $carrier = Carrier::create(['name' => 'Evergreen', 'code' => 'EGLV', 'mode' => 'SEA']);
        $origin = Location::create(['name' => 'Origin Port', 'code' => 'ORIG', 'city' => 'Origin', 'country' => 'ID', 'latitude' => 0, 'longitude' => 0, 'type' => 'PORT']);
        $dest = Location::create(['name' => 'Dest Port', 'code' => 'DEST', 'city' => 'Dest', 'country' => 'US', 'latitude' => 30, 'longitude' => -110, 'type' => 'PORT']);

        $this->shipment = Shipment::create([
            'shipment_number' => 'CT-EXC-001',
            'user_id' => $this->customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $dest->id,
            'cargo_type' => 'Automotive Parts',
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(10),
            'estimated_arrival' => now()->addDays(10),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
        ]);
    }

    public function test_operator_can_raise_exception(): void
    {
        $exception = $this->exceptionService->raiseException($this->shipment, [
            'exception_type' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'title' => 'Customs Physical Examination Required',
            'description' => 'Container flagged for X-ray scan and physical verification.',
            'additional_delay_hours' => 20,
        ], $this->operator);

        $this->assertEquals(ShipmentException::STATUS_OPEN, $exception->status);
        $this->assertEquals('CUSTOMS_HOLD', $exception->exception_type);
        $this->assertDatabaseHas('shipment_exceptions', [
            'shipment_id' => $this->shipment->id,
            'exception_type' => 'CUSTOMS_HOLD',
            'status' => 'OPEN',
        ]);

        // Verify delay was re-evaluated
        $freshShipment = $this->shipment->fresh();
        $this->assertEquals(Shipment::DELAY_DELAYED, $freshShipment->delay_status);
        $this->assertEquals(20, $freshShipment->delay_hours);
        $this->assertEquals('MEDIUM', $freshShipment->delay_severity);

        // Verify tracking event with is_exception = true was created
        $this->assertDatabaseHas('tracking_events', [
            'shipment_id' => $this->shipment->id,
            'is_exception' => true,
        ]);
    }

    public function test_operator_can_resolve_exception(): void
    {
        $exception = $this->exceptionService->raiseException($this->shipment, [
            'exception_type' => 'DOCUMENTATION_ISSUE',
            'severity' => 'MEDIUM',
            'title' => 'Missing Certificate of Origin',
            'description' => 'Awaiting stamped PDF from exporter.',
        ], $this->operator);

        $resolved = $this->exceptionService->resolveException($exception, [
            'resolution_notes' => 'Certificate received, authenticated, and customs clearance granted.',
        ], $this->operator);

        $this->assertEquals(ShipmentException::STATUS_RESOLVED, $resolved->status);
        $this->assertNotNull($resolved->resolved_at);
        $this->assertEquals($this->operator->id, $resolved->resolved_by);

        // Verify customer received notification
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->customer->id,
            'type' => 'EXCEPTION_RESOLVED',
        ]);
    }
}

