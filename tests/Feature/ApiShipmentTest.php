<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiShipmentTest extends TestCase
{
    use RefreshDatabase;

    protected User $operator;
    protected User $customer;
    protected Carrier $carrier;
    protected Location $origin;
    protected Location $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::factory()->create(['role' => 'operator']);
        $this->customer = User::factory()->create(['role' => 'customer']);

        $this->carrier = Carrier::create(['name' => 'Maersk', 'code' => 'MAEU', 'mode' => 'SEA']);
        $this->origin = Location::create(['name' => 'JKT Port', 'code' => 'IDTPP', 'city' => 'Jakarta', 'country' => 'ID', 'latitude' => -6.1, 'longitude' => 106.8, 'type' => 'PORT']);
        $this->destination = Location::create(['name' => 'RTM Port', 'code' => 'NLRTM', 'city' => 'Rotterdam', 'country' => 'NL', 'latitude' => 51.9, 'longitude' => 4.4, 'type' => 'PORT']);
    }

    public function test_api_shipments_index_requires_authentication(): void
    {
        $response = $this->getJson('/api/shipments');
        $response->assertStatus(401);
    }

    public function test_authenticated_operator_can_list_shipments(): void
    {
        Sanctum::actingAs($this->operator);

        Shipment::create([
            'shipment_number' => 'CT-API-001',
            'user_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Solar Panels',
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(5),
            'estimated_arrival' => now()->addDays(5),
            'current_status' => 'IN_TRANSIT',
        ]);

        $response = $this->getJson('/api/shipments');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'shipment_number', 'current_status', 'cargo_type'],
                ],
                'meta' => ['current_page', 'last_page', 'total'],
            ]);
    }

    public function test_operator_can_create_shipment_via_api(): void
    {
        Sanctum::actingAs($this->operator);

        $payload = [
            'user_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Textile Consignment',
            'weight_kg' => 2500,
            'volume_cbm' => 12.5,
            'expected_departure' => now()->toDateTimeString(),
            'expected_arrival' => now()->addDays(7)->toDateTimeString(),
        ];

        $response = $this->postJson('/api/shipments', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Shipment successfully created.',
            ]);

        $this->assertDatabaseHas('shipments', ['cargo_type' => 'Textile Consignment']);
    }

    public function test_operator_can_add_tracking_event_via_api(): void
    {
        Sanctum::actingAs($this->operator);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-API-TRK',
            'user_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Auto Parts',
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(4),
            'estimated_arrival' => now()->addDays(4),
            'current_status' => 'CREATED',
        ]);

        $payload = [
            'status' => 'IN_TRANSIT',
            'location_name' => 'Strait of Malacca Checkpoint',
            'latitude' => 2.5,
            'longitude' => 101.5,
            'description' => 'Vessel cruising normal shipping corridor',
        ];

        $response = $this->postJson("/api/shipments/{$shipment->id}/tracking", $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'status' => 'IN_TRANSIT',
                    'location_name' => 'Strait of Malacca Checkpoint',
                ],
            ]);
    }

    public function test_operator_can_raise_and_resolve_exception_via_api(): void
    {
        Sanctum::actingAs($this->operator);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-API-EXC',
            'user_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Perishables',
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(3),
            'estimated_arrival' => now()->addDays(3),
            'current_status' => 'IN_TRANSIT',
        ]);

        // Raise exception via POST /api/shipments/{id}/exceptions
        $raiseResponse = $this->postJson("/api/shipments/{$shipment->id}/exceptions", [
            'exception_type' => 'PORT_CONGESTION',
            'severity' => 'HIGH',
            'title' => 'Berth Congestion at Destination Port',
            'description' => 'Waiting for pilot board; 12h queue.',
            'additional_delay_hours' => 12,
        ]);

        $raiseResponse->assertStatus(201);
        $exceptionId = $raiseResponse->json('data.id');

        // Resolve exception via PATCH /api/exceptions/{id}
        $resolveResponse = $this->patchJson("/api/exceptions/{$exceptionId}", [
            'resolution_notes' => 'Pilot boat assigned; vessel secured at berth 3.',
        ]);

        $resolveResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'status' => 'RESOLVED',
                ],
            ]);
    }
}

