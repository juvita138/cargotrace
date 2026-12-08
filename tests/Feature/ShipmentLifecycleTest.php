<?php

namespace Tests\Feature;

use App\Exceptions\InvalidStatusTransitionException;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ShipmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $operator;

    protected User $customer1;

    protected User $customer2;

    protected Carrier $carrier;

    protected Location $origin;

    protected Location $destination;

    protected ShipmentService $shipmentService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shipmentService = app(ShipmentService::class);

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->operator = User::factory()->create(['role' => 'operator']);
        $this->customer1 = User::factory()->create(['role' => 'customer']);
        $this->customer2 = User::factory()->create(['role' => 'customer']);

        $this->carrier = Carrier::create([
            'name' => 'Maersk Line',
            'code' => 'MAEU',
            'mode' => 'SEA',
            'is_active' => true,
        ]);

        $this->origin = Location::create([
            'name' => 'Port of Tanjung Priok',
            'code' => 'IDTPP',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.1022,
            'longitude' => 106.8833,
            'type' => 'PORT',
        ]);

        $this->destination = Location::create([
            'name' => 'Port of Rotterdam',
            'code' => 'NLRTM',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.9054,
            'longitude' => 4.4666,
            'type' => 'PORT',
        ]);
    }

    public function test_operator_can_create_shipment(): void
    {
        $payload = [
            'user_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Electronic Microprocessors',
            'weight_kg' => 1500.5,
            'volume_cbm' => 8.2,
            'expected_departure' => now()->toDateTimeString(),
            'expected_arrival' => now()->addDays(5)->toDateTimeString(),
        ];

        $response = $this->actingAs($this->operator)->post('/shipments', $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('shipments', [
            'user_id' => $this->customer1->id,
            'cargo_type' => 'Electronic Microprocessors',
            'current_status' => 'CREATED',
        ]);
    }

    public function test_customer_cannot_create_shipment(): void
    {
        $payload = [
            'user_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Forbidden Cargo',
            'weight_kg' => 100,
            'volume_cbm' => 1,
            'expected_departure' => now()->toDateTimeString(),
            'expected_arrival' => now()->addDays(2)->toDateTimeString(),
        ];

        $response = $this->actingAs($this->customer1)->post('/shipments', $payload);
        $response->assertStatus(403);
    }

    public function test_valid_lifecycle_status_transitions(): void
    {
        $shipment = $this->shipmentService->createShipment([
            'user_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Standard Cargo',
            'weight_kg' => 500,
            'volume_cbm' => 2,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(3),
        ], $this->operator);

        $this->assertEquals(Shipment::STATUS_CREATED, $shipment->current_status);

        // CREATED -> BOOKED
        $shipment = $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_BOOKED, $this->operator);
        $this->assertEquals(Shipment::STATUS_BOOKED, $shipment->current_status);

        // BOOKED -> PICKED_UP
        $shipment = $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_PICKED_UP, $this->operator);
        $this->assertEquals(Shipment::STATUS_PICKED_UP, $shipment->current_status);

        // PICKED_UP -> IN_TRANSIT
        $shipment = $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_IN_TRANSIT, $this->operator);
        $this->assertEquals(Shipment::STATUS_IN_TRANSIT, $shipment->current_status);

        // IN_TRANSIT -> DELIVERED
        $shipment = $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_DELIVERED, $this->operator);
        $this->assertEquals(Shipment::STATUS_DELIVERED, $shipment->current_status);
        $this->assertNotNull($shipment->actual_arrival);
    }

    public function test_invalid_status_update_is_rejected_and_audited(): void
    {
        $shipment = $this->shipmentService->createShipment([
            'user_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Delivered Cargo',
            'weight_kg' => 500,
            'volume_cbm' => 2,
            'expected_departure' => now()->subDays(5),
            'expected_arrival' => now()->subDay(),
        ], $this->operator);

        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_BOOKED, $this->operator);
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_PICKED_UP, $this->operator);
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_IN_TRANSIT, $this->operator);
        $this->shipmentService->transitionStatus($shipment, Shipment::STATUS_DELIVERED, $this->operator);

        try {
            $this->shipmentService->updateShipment(
                $shipment,
                ['current_status' => Shipment::STATUS_CREATED],
                $this->operator
            );
            $this->fail('A delivered shipment must not return to CREATED.');
        } catch (InvalidStatusTransitionException) {
            $this->assertDatabaseHas('audit_logs', [
                'action' => 'STATUS_TRANSITION_REJECTED',
                'auditable_type' => Shipment::class,
                'auditable_id' => $shipment->id,
            ]);
        }
    }

    public function test_customer_cannot_view_another_customers_shipment(): void
    {
        $shipment1 = $this->shipmentService->createShipment([
            'user_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Private Goods',
            'weight_kg' => 100,
            'volume_cbm' => 1,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(2),
        ], $this->operator);

        // Customer 2 tries to view Customer 1's shipment
        $response = $this->actingAs($this->customer2)->get("/shipments/{$shipment1->id}");
        $response->assertStatus(403);
    }

    public function test_authorized_user_can_view_shipment_details_page(): void
    {
        $shipment = $this->shipmentService->createShipment([
            'user_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Retail Electronics',
            'weight_kg' => 250,
            'volume_cbm' => 1.5,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(3),
        ], $this->operator);

        // Admin can view
        $this->actingAs($this->admin)
            ->get("/shipments/{$shipment->id}")
            ->assertStatus(200)
            ->assertSee($shipment->shipment_number);

        // Operator can view
        $this->actingAs($this->operator)
            ->get("/shipments/{$shipment->id}")
            ->assertStatus(200)
            ->assertSee($shipment->shipment_number);

        // Owner customer can view
        $this->actingAs($this->customer1)
            ->get("/shipments/{$shipment->id}")
            ->assertStatus(200)
            ->assertSee($shipment->shipment_number);
    }
}
