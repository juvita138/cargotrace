<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Currency;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\User;
use Database\Seeders\CurrencySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiCurrencyPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer1;
    protected User $customer2;
    protected User $operator;
    protected Carrier $carrier;
    protected Location $origin;
    protected Location $destination;
    protected Shipment $shipment1;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CurrencySeeder::class);

        $this->customer1 = User::factory()->create(['role' => 'customer']);
        $this->customer2 = User::factory()->create(['role' => 'customer']);
        $this->operator = User::factory()->create(['role' => 'operator']);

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
            'longitude' => 4.4667,
            'type' => 'PORT',
        ]);

        $this->shipment1 = Shipment::create([
            'shipment_number' => 'CT-TEST-001',
            'user_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Industrial Machines',
            'weight_kg' => 1200,
            'volume_cbm' => 5,
            'total_cost' => 32000000.00, // Rp 32.000.000
            'payment_status' => Shipment::PAYMENT_UNPAID,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(14),
            'estimated_arrival' => now()->addDays(14),
            'current_status' => Shipment::STATUS_CREATED,
        ]);
    }

    public function test_currencies_are_seeded_with_correct_exchange_rates(): void
    {
        $this->assertDatabaseHas('currencies', ['code' => 'IDR', 'symbol' => 'Rp', 'exchange_rate' => 1.0000]);
        $this->assertDatabaseHas('currencies', ['code' => 'USD', 'symbol' => '$', 'exchange_rate' => 16000.0000]);
        $this->assertDatabaseHas('currencies', ['code' => 'SGD', 'symbol' => 'S$', 'exchange_rate' => 12000.0000]);
        $this->assertDatabaseHas('currencies', ['code' => 'MYR', 'symbol' => 'RM', 'exchange_rate' => 3600.0000]);

        $usd = Currency::where('code', 'USD')->first();
        $this->assertEquals(2000.0, $usd->convertFromIdr(32000000.0));
    }

    public function test_customer_can_view_payment_page_with_currency_options(): void
    {
        $response = $this->actingAs($this->customer1)->get("/shipments/{$this->shipment1->id}/payment");

        $response->assertStatus(200);
        $response->assertSee('Pembayaran Tagihan Pengiriman');
        $response->assertSee('IDR');
        $response->assertSee('USD');
        $response->assertSee('SGD');
        $response->assertSee('MYR');
        $response->assertSee('data-rate="16000"', false);
    }

    public function test_customer_cannot_view_payment_page_for_other_customers_shipment(): void
    {
        $response = $this->actingAs($this->customer2)->get("/shipments/{$this->shipment1->id}/payment");
        $response->assertStatus(403);
    }

    public function test_customer_can_pay_in_usd_with_server_side_conversion(): void
    {
        // Rp 32.000.000 / 16.000 = $2,000.00
        $response = $this->actingAs($this->customer1)->post("/shipments/{$this->shipment1->id}/payment", [
            'currency_code' => 'USD',
            'payment_method' => 'Virtual Account (Auto Verify)',
            // Attempt to send fake client-side rate/amount to test server-side recalculation
            'exchange_rate' => 99999,
            'paid_amount' => 1,
        ]);

        $response->assertRedirect("/shipments/{$this->shipment1->id}");
        $response->assertSessionHas('success');

        $this->shipment1->refresh();

        // Must take actual rate from database (16000) and calculate correct amount (2000.00)
        $this->assertEquals('USD', $this->shipment1->currency_code);
        $this->assertEquals(16000.0, $this->shipment1->exchange_rate);
        $this->assertEquals(2000.00, $this->shipment1->paid_amount);
        $this->assertEquals(Shipment::PAYMENT_PAID, $this->shipment1->payment_status);
        $this->assertNotNull($this->shipment1->paid_at);

        // Verify Audit Log was recorded
        $this->assertDatabaseHas('audit_logs', [
            'auditable_type' => Shipment::class,
            'auditable_id' => $this->shipment1->id,
            'action' => 'SHIPMENT_PAYMENT_PROCESSED',
        ]);

        // Verify In-App Notification was generated for customer
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->customer1->id,
            'type' => 'INFO',
        ]);
    }

    public function test_customer_can_pay_in_sgd(): void
    {
        // Rp 32.000.000 / 12.000 = 2666.67 SGD
        $response = $this->actingAs($this->customer1)->post("/shipments/{$this->shipment1->id}/payment", [
            'currency_code' => 'SGD',
            'payment_method' => 'Bank Transfer (BCA/Mandiri/BNI)',
        ]);

        $response->assertRedirect("/shipments/{$this->shipment1->id}");

        $this->shipment1->refresh();
        $this->assertEquals('SGD', $this->shipment1->currency_code);
        $this->assertEquals(12000.0, $this->shipment1->exchange_rate);
        $this->assertEquals(2666.67, $this->shipment1->paid_amount);
        $this->assertTrue($this->shipment1->isPaid());
    }

    public function test_customer_can_pay_in_idr_base_currency(): void
    {
        // Rp 32.000.000 / 1 = 32.000.000 IDR
        $response = $this->actingAs($this->customer1)->post("/shipments/{$this->shipment1->id}/payment", [
            'currency_code' => 'IDR',
            'payment_method' => 'Bank Transfer (BCA/Mandiri/BNI)',
        ]);

        $response->assertRedirect("/shipments/{$this->shipment1->id}");

        $this->shipment1->refresh();
        $this->assertEquals('IDR', $this->shipment1->currency_code);
        $this->assertEquals(1.0, $this->shipment1->exchange_rate);
        $this->assertEquals(32000000.0, $this->shipment1->paid_amount);
        $this->assertTrue($this->shipment1->isPaid());
    }

    public function test_invalid_currency_code_fails_validation(): void
    {
        $response = $this->actingAs($this->customer1)->post("/shipments/{$this->shipment1->id}/payment", [
            'currency_code' => 'INVALID_CURRENCY',
        ]);

        $response->assertSessionHasErrors(['currency_code']);
    }

    public function test_cannot_repay_already_paid_shipment(): void
    {
        $this->shipment1->update([
            'payment_status' => Shipment::PAYMENT_PAID,
            'paid_amount' => 2000.00,
            'currency_code' => 'USD',
            'exchange_rate' => 16000.0,
            'paid_at' => now(),
        ]);

        $response = $this->actingAs($this->customer1)->post("/shipments/{$this->shipment1->id}/payment", [
            'currency_code' => 'USD',
        ]);

        $response->assertRedirect("/shipments/{$this->shipment1->id}");
        $response->assertSessionHas('info');
    }
}
