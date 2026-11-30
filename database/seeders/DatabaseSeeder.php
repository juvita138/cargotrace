<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Services\EtaService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CurrencySeeder::class);

        $etaService = app(EtaService::class);

        // 1. Create Users (Admin, Operator, Customer)
        $admin = User::firstOrCreate(
            ['email' => 'admin@cargotrace.test'],
            [
                'name' => 'Alexander Vance (Global Admin)',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'company' => 'CargoTrace Global Logistics Ltd.',
                'phone' => '+62 811-9876-0001',
            ]
        );

        $operator = User::firstOrCreate(
            ['email' => 'operator@cargotrace.test'],
            [
                'name' => 'Sarah Jenkins (Logistics Operator)',
                'password' => Hash::make('password123'),
                'role' => 'operator',
                'company' => 'CargoTrace Operations Hub',
                'phone' => '+62 812-4455-0002',
            ]
        );

        $customer1 = User::firstOrCreate(
            ['email' => 'customer@cargotrace.test'],
            [
                'name' => 'Hendra Setiawan',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'company' => 'PT Global Elektronik Nusantara',
                'phone' => '+62 813-7788-0003',
            ]
        );

        $customer2 = User::firstOrCreate(
            ['email' => 'customer2@cargotrace.test'],
            [
                'name' => 'Bambang Kusuma',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'company' => 'PT Agro Pacific Commodities',
                'phone' => '+62 815-1122-0004',
            ]
        );

        // 2. Create Carriers
        $carriersData = [
            [
                'name' => 'A.P. Moller - Maersk Line',
                'code' => 'MAEU',
                'contact_email' => 'operations@maersk.com',
                'contact_phone' => '+45 3363 3363',
                'mode' => 'SEA',
                'is_active' => true,
            ],
            [
                'name' => 'DHL Global Forwarding',
                'code' => 'DHLA',
                'contact_email' => 'cargo.support@dhl.com',
                'contact_phone' => '+49 228 1820',
                'mode' => 'AIR',
                'is_active' => true,
            ],
            [
                'name' => 'MSC Mediterranean Shipping Company',
                'code' => 'MSCU',
                'contact_email' => 'info@msc.com',
                'contact_phone' => '+41 22 703 8888',
                'mode' => 'SEA',
                'is_active' => true,
            ],
            [
                'name' => 'Evergreen Marine Corporation',
                'code' => 'EGLV',
                'contact_email' => 'csd@evergreen-marine.com',
                'contact_phone' => '+886 2 2505 7766',
                'mode' => 'SEA',
                'is_active' => true,
            ],
            [
                'name' => 'FedEx Trade & Air Cargo',
                'code' => 'FDXC',
                'contact_email' => 'express@fedex.com',
                'contact_phone' => '+1 800 463 3339',
                'mode' => 'AIR',
                'is_active' => true,
            ],
        ];

        $carrierModels = [];
        foreach ($carriersData as $c) {
            $carrierModels[$c['code']] = Carrier::firstOrCreate(['code' => $c['code']], $c);
        }

        // 3. Create Locations
        $locationsData = [
            'IDTPP' => [
                'name' => 'Port of Tanjung Priok',
                'code' => 'IDTPP',
                'city' => 'Jakarta',
                'country' => 'Indonesia',
                'latitude' => -6.1022,
                'longitude' => 106.8833,
                'type' => 'PORT',
            ],
            'SGSIN' => [
                'name' => 'Port of Singapore',
                'code' => 'SGSIN',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'latitude' => 1.2644,
                'longitude' => 103.8220,
                'type' => 'PORT',
            ],
            'NLRTM' => [
                'name' => 'Port of Rotterdam',
                'code' => 'NLRTM',
                'city' => 'Rotterdam',
                'country' => 'Netherlands',
                'latitude' => 51.9054,
                'longitude' => 4.4666,
                'type' => 'PORT',
            ],
            'USLAX' => [
                'name' => 'Port of Los Angeles',
                'code' => 'USLAX',
                'city' => 'Los Angeles',
                'country' => 'United States',
                'latitude' => 33.7431,
                'longitude' => -118.2673,
                'type' => 'PORT',
            ],
            'AUSYD' => [
                'name' => 'Port of Sydney',
                'code' => 'AUSYD',
                'city' => 'Sydney',
                'country' => 'Australia',
                'latitude' => -33.8688,
                'longitude' => 151.2093,
                'type' => 'PORT',
            ],
            'IDCGK' => [
                'name' => 'Soekarno-Hatta Air Freight Terminal',
                'code' => 'IDCGK',
                'city' => 'Tangerang',
                'country' => 'Indonesia',
                'latitude' => -6.1275,
                'longitude' => 106.6537,
                'type' => 'AIRPORT',
            ],
            'DEFRA' => [
                'name' => 'Frankfurt CargoCity South',
                'code' => 'DEFRA',
                'city' => 'Frankfurt',
                'country' => 'Germany',
                'latitude' => 50.0379,
                'longitude' => 8.5622,
                'type' => 'AIRPORT',
            ],
            'IDSUB' => [
                'name' => 'Port of Tanjung Perak',
                'code' => 'IDSUB',
                'city' => 'Surabaya',
                'country' => 'Indonesia',
                'latitude' => -7.1994,
                'longitude' => 112.7303,
                'type' => 'PORT',
            ],
        ];

        $locationModels = [];
        foreach ($locationsData as $code => $loc) {
            $locationModels[$code] = Location::firstOrCreate(['code' => $code], $loc);
        }

        // 4. Seed Shipments & Scenarios (Matching Slide 23 Group Scenarios)
        
        // Scenario 1: Group A (Southeast Asia -> Europe, Jakarta to Rotterdam, Customs Hold, Delayed 14h, Medium)
        $now = Carbon::now();
        $departure1 = $now->copy()->subDays(6);
        $expectedArrival1 = $now->copy()->addDays(5)->setTime(14, 0);
        $estimatedArrival1 = $expectedArrival1->copy()->addHours(14); // 14 hours delay

        $shipment1 = Shipment::create([
            'shipment_number' => 'CT-2026-SE01',
            'reference_number' => 'BL-MAEU-849201',
            'user_id' => $customer1->id,
            'carrier_id' => $carrierModels['MAEU']->id,
            'origin_id' => $locationModels['IDTPP']->id,
            'destination_id' => $locationModels['NLRTM']->id,
            'cargo_type' => 'Consumer Electronics & Display Modules',
            'weight_kg' => 18450.00,
            'volume_cbm' => 54.20,
            'expected_departure' => $departure1,
            'actual_departure' => $departure1->copy()->addHours(2),
            'expected_arrival' => $expectedArrival1,
            'estimated_arrival' => $estimatedArrival1,
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'notes' => 'Route: Jakarta -> Singapore Strait -> Suez Canal -> Port of Rotterdam. Priority commercial cargo.',
        ]);
        $etaService->applyDelayEvaluation($shipment1, true);

        // Items for Shipment 1
        ShipmentItem::create([
            'shipment_id' => $shipment1->id,
            'description' => '4K Ultra-HD OLED Smart Displays (55-inch)',
            'quantity' => 240,
            'unit' => 'cartons',
            'weight_kg' => 7200.00,
            'dimensions' => '140x25x90 cm',
            'hs_code' => '8528.52',
        ]);
        ShipmentItem::create([
            'shipment_id' => $shipment1->id,
            'description' => 'Solid State Drive Modules NVMe 2TB',
            'quantity' => 1200,
            'unit' => 'boxes',
            'weight_kg' => 2400.00,
            'dimensions' => '40x30x20 cm',
            'hs_code' => '8471.70',
        ]);

        // Tracking timeline for Shipment 1
        $events1 = [
            [
                'status' => Shipment::STATUS_CREATED,
                'event_time' => $departure1->copy()->subDays(1),
                'location_id' => $locationModels['IDTPP']->id,
                'location_name' => 'Port of Tanjung Priok, Jakarta',
                'latitude' => -6.1022,
                'longitude' => 106.8833,
                'description' => 'Cargo booked and export documentation submitted.',
                'is_exception' => false,
            ],
            [
                'status' => Shipment::STATUS_PICKED_UP,
                'event_time' => $departure1,
                'location_id' => $locationModels['IDTPP']->id,
                'location_name' => 'Tanjung Priok Container Terminal 1',
                'latitude' => -6.1022,
                'longitude' => 106.8833,
                'description' => 'Container loaded onto vessel Maersk Mc-Kinney Moller.',
                'is_exception' => false,
            ],
            [
                'status' => Shipment::STATUS_IN_TRANSIT,
                'event_time' => $departure1->copy()->addDays(2),
                'location_id' => $locationModels['SGSIN']->id,
                'location_name' => 'Port of Singapore Transshipment Hub',
                'latitude' => 1.2644,
                'longitude' => 103.8220,
                'description' => 'Arrived at Singapore for feeder transshipment and refueling.',
                'is_exception' => false,
            ],
            [
                'status' => 'IN_TRANSIT',
                'event_time' => $departure1->copy()->addDays(4),
                'location_id' => null,
                'location_name' => 'Gulf of Aden / Red Sea Approach',
                'latitude' => 12.7855,
                'longitude' => 45.0187,
                'description' => 'Navigating Red Sea corridor under naval escort convoy.',
                'is_exception' => false,
            ],
            [
                'status' => 'EXCEPTION',
                'event_time' => $now->copy()->subHours(8),
                'location_id' => null,
                'location_name' => 'Port Said Transit Anchorage',
                'latitude' => 31.2653,
                'longitude' => 32.3019,
                'description' => '[EXCEPTION - CUSTOMS_HOLD] Extended customs regulatory security audit for dual-use tech manifests.',
                'is_exception' => true,
            ],
        ];

        foreach ($events1 as $ev) {
            TrackingEvent::create(array_merge($ev, [
                'shipment_id' => $shipment1->id,
                'created_by' => $operator->id,
            ]));
        }

        // Exception for Shipment 1
        ShipmentException::create([
            'shipment_id' => $shipment1->id,
            'exception_type' => 'CUSTOMS_HOLD',
            'severity' => 'MEDIUM',
            'status' => 'OPEN',
            'title' => 'Customs Manifest Audit at Port Said Transit Point',
            'description' => 'Customs officers requested additional export control certificate clarification for semiconductor batch. 14 hours transit delay expected.',
            'detected_at' => $now->copy()->subHours(8),
        ]);


        // Scenario 2: Group B (Asia -> North America, Singapore to Los Angeles, Weather Delay, Delayed 26h, High)
        $departure2 = $now->copy()->subDays(8);
        $expectedArrival2 = $now->copy()->addDays(3)->setTime(18, 0);
        $estimatedArrival2 = $expectedArrival2->copy()->addHours(26); // 26h delay (HIGH)

        $shipment2 = Shipment::create([
            'shipment_number' => 'CT-2026-AS02',
            'reference_number' => 'BL-EGLV-993810',
            'user_id' => $customer2->id,
            'carrier_id' => $carrierModels['EGLV']->id,
            'origin_id' => $locationModels['SGSIN']->id,
            'destination_id' => $locationModels['USLAX']->id,
            'cargo_type' => 'Precision Automotive Transmissions & EV Motors',
            'weight_kg' => 24100.00,
            'volume_cbm' => 62.00,
            'expected_departure' => $departure2,
            'actual_departure' => $departure2,
            'expected_arrival' => $expectedArrival2,
            'estimated_arrival' => $estimatedArrival2,
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'notes' => 'Trans-Pacific maritime crossing. Subject to North Pacific low pressure storm bypass.',
        ]);
        $etaService->applyDelayEvaluation($shipment2, true);

        ShipmentItem::create([
            'shipment_id' => $shipment2->id,
            'description' => 'Electric Vehicle Powertrain Drive Units',
            'quantity' => 80,
            'unit' => 'pallets',
            'weight_kg' => 19500.00,
            'dimensions' => '120x100x120 cm',
            'hs_code' => '8708.99',
        ]);

        $events2 = [
            [
                'status' => Shipment::STATUS_CREATED,
                'event_time' => $departure2->copy()->subDays(2),
                'location_id' => $locationModels['SGSIN']->id,
                'location_name' => 'Jurong Port, Singapore',
                'latitude' => 1.2644,
                'longitude' => 103.8220,
                'description' => 'Booking confirmed with Evergreen Marine.',
                'is_exception' => false,
            ],
            [
                'status' => Shipment::STATUS_PICKED_UP,
                'event_time' => $departure2,
                'location_id' => $locationModels['SGSIN']->id,
                'location_name' => 'Port of Singapore Berth 4',
                'latitude' => 1.2644,
                'longitude' => 103.8220,
                'description' => 'Loaded aboard Evergreen Ever Golden vessel.',
                'is_exception' => false,
            ],
            [
                'status' => Shipment::STATUS_IN_TRANSIT,
                'event_time' => $departure2->copy()->addDays(3),
                'location_id' => null,
                'location_name' => 'Mid-Pacific Ocean Waypoint',
                'latitude' => 28.5200,
                'longitude' => 165.4100,
                'description' => 'Cruising North Pacific route at 19.5 knots.',
                'is_exception' => false,
            ],
            [
                'status' => 'EXCEPTION',
                'event_time' => $now->copy()->subHours(16),
                'location_id' => null,
                'location_name' => 'East Pacific Weather Route Divergence',
                'latitude' => 32.1000,
                'longitude' => -140.2500,
                'description' => '[EXCEPTION - WEATHER_DELAY] Severe cyclonic storm in Eastern Pacific forced 300 NM southern deviation.',
                'is_exception' => true,
            ],
        ];

        foreach ($events2 as $ev) {
            TrackingEvent::create(array_merge($ev, [
                'shipment_id' => $shipment2->id,
                'created_by' => $operator->id,
            ]));
        }

        ShipmentException::create([
            'shipment_id' => $shipment2->id,
            'exception_type' => 'WEATHER_DELAY',
            'severity' => 'HIGH',
            'status' => 'INVESTIGATING',
            'title' => 'Severe Pacific Low Pressure Storm Front',
            'description' => 'Vessel captain altered course to safeguard cargo from 8-meter swells, adding 26 hours to estimated arrival at Port of Los Angeles.',
            'detected_at' => $now->copy()->subHours(16),
        ]);


        // Scenario 3: Group C (Southeast Asia -> Australia, Jakarta to Sydney, Delivered, On-time)
        $departure3 = $now->copy()->subDays(12);
        $expectedArrival3 = $now->copy()->subDays(2)->setTime(10, 0);
        $actualArrival3 = $expectedArrival3->copy()->subHours(4); // Delivered early!

        $shipment3 = Shipment::create([
            'shipment_number' => 'CT-2026-AU03',
            'reference_number' => 'BL-MSCU-481903',
            'user_id' => $customer2->id,
            'carrier_id' => $carrierModels['MSCU']->id,
            'origin_id' => $locationModels['IDTPP']->id,
            'destination_id' => $locationModels['AUSYD']->id,
            'cargo_type' => 'Premium Arabica Coffee Beans & Spices',
            'weight_kg' => 14200.00,
            'volume_cbm' => 42.50,
            'expected_departure' => $departure3,
            'actual_departure' => $departure3,
            'expected_arrival' => $expectedArrival3,
            'estimated_arrival' => $expectedArrival3,
            'actual_arrival' => $actualArrival3,
            'current_status' => Shipment::STATUS_DELIVERED,
            'notes' => 'Reefer container set at constant +18C. Direct maritime transit.',
        ]);
        $etaService->applyDelayEvaluation($shipment3, true);

        ShipmentItem::create([
            'shipment_id' => $shipment3->id,
            'description' => 'Toraja Single Origin Green Coffee Beans (Jute Bags)',
            'quantity' => 200,
            'unit' => 'bags',
            'weight_kg' => 12000.00,
            'dimensions' => '100x60x40 cm',
            'hs_code' => '0901.11',
        ]);

        $events3 = [
            [
                'status' => Shipment::STATUS_CREATED,
                'event_time' => $departure3->copy()->subDays(2),
                'location_id' => $locationModels['IDTPP']->id,
                'location_name' => 'Tanjung Priok Logistics Center',
                'latitude' => -6.1022,
                'longitude' => 106.8833,
                'description' => 'Phytosanitary inspection cleared. Shipment registered.',
                'is_exception' => false,
            ],
            [
                'status' => Shipment::STATUS_PICKED_UP,
                'event_time' => $departure3,
                'location_id' => $locationModels['IDTPP']->id,
                'location_name' => 'Port of Tanjung Priok, Jakarta',
                'latitude' => -6.1022,
                'longitude' => 106.8833,
                'description' => 'Container loaded aboard MSC Sydney Express.',
                'is_exception' => false,
            ],
            [
                'status' => Shipment::STATUS_IN_TRANSIT,
                'event_time' => $departure3->copy()->addDays(5),
                'location_id' => null,
                'location_name' => 'Timor Sea / Northern Australia Basin',
                'latitude' => -12.1400,
                'longitude' => 128.5500,
                'description' => 'In transit through Timor Sea without weather disruptions.',
                'is_exception' => false,
            ],
            [
                'status' => Shipment::STATUS_DELIVERED,
                'event_time' => $actualArrival3,
                'location_id' => $locationModels['AUSYD']->id,
                'location_name' => 'Port of Sydney (Port Botany Terminal)',
                'latitude' => -33.8688,
                'longitude' => 151.2093,
                'description' => 'Container successfully offloaded, customs cleared, and signed off by consignee.',
                'is_exception' => false,
            ],
        ];

        foreach ($events3 as $ev) {
            TrackingEvent::create(array_merge($ev, [
                'shipment_id' => $shipment3->id,
                'created_by' => $operator->id,
            ]));
        }


        // Scenario 4: Air Freight Frankfurt to Jakarta (Customer 1, Status: PICKED_UP)
        $departure4 = $now->copy()->subHours(10);
        $expectedArrival4 = $now->copy()->addHours(14);
        $shipment4 = Shipment::create([
            'shipment_number' => 'CT-2026-EU04',
            'reference_number' => 'AWB-DHLA-772910',
            'user_id' => $customer1->id,
            'carrier_id' => $carrierModels['DHLA']->id,
            'origin_id' => $locationModels['DEFRA']->id,
            'destination_id' => $locationModels['IDCGK']->id,
            'cargo_type' => 'Temperature-controlled Biopharmaceuticals & Vaccines',
            'weight_kg' => 1250.00,
            'volume_cbm' => 6.80,
            'expected_departure' => $departure4,
            'actual_departure' => $departure4,
            'expected_arrival' => $expectedArrival4,
            'estimated_arrival' => $expectedArrival4,
            'current_status' => Shipment::STATUS_PICKED_UP,
            'notes' => 'Requires active dry-ice temperature monitoring at -20C.',
        ]);
        $etaService->applyDelayEvaluation($shipment4, true);

        ShipmentItem::create([
            'shipment_id' => $shipment4->id,
            'description' => 'Insulin Biosimilar Ampoules (Cryogenic Pallet)',
            'quantity' => 5000,
            'unit' => 'vials',
            'weight_kg' => 1250.00,
            'dimensions' => '120x80x110 cm',
            'hs_code' => '3004.31',
        ]);

        TrackingEvent::create([
            'shipment_id' => $shipment4->id,
            'status' => Shipment::STATUS_CREATED,
            'event_time' => $departure4->copy()->subHours(8),
            'location_id' => $locationModels['DEFRA']->id,
            'location_name' => 'Frankfurt CargoCity South',
            'latitude' => 50.0379,
            'longitude' => 8.5622,
            'description' => 'Cold chain storage verified and airway bill issued.',
            'is_exception' => false,
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $shipment4->id,
            'status' => Shipment::STATUS_PICKED_UP,
            'event_time' => $departure4,
            'location_id' => $locationModels['DEFRA']->id,
            'location_name' => 'Frankfurt Airport Terminal 2 Cargo',
            'latitude' => 50.0379,
            'longitude' => 8.5622,
            'description' => 'Loaded into Boeing 777-200F climate-controlled main cargo hold.',
            'is_exception' => false,
            'created_by' => $operator->id,
        ]);


        // Scenario 5: Domestic Surabaya to Jakarta (Status: BOOKED)
        $departure5 = $now->copy()->addDays(1);
        $expectedArrival5 = $now->copy()->addDays(3);
        $shipment5 = Shipment::create([
            'shipment_number' => 'CT-2026-DM05',
            'reference_number' => 'DO-FEDX-119283',
            'user_id' => $customer1->id,
            'carrier_id' => $carrierModels['FDXC']->id,
            'origin_id' => $locationModels['IDSUB']->id,
            'destination_id' => $locationModels['IDTPP']->id,
            'cargo_type' => 'Textiles & Industrial Garments',
            'weight_kg' => 4500.00,
            'volume_cbm' => 18.00,
            'expected_departure' => $departure5,
            'expected_arrival' => $expectedArrival5,
            'estimated_arrival' => $expectedArrival5,
            'current_status' => Shipment::STATUS_BOOKED,
            'notes' => 'Inter-island freight consolidation.',
        ]);
        $etaService->applyDelayEvaluation($shipment5, true);

        ShipmentItem::create([
            'shipment_id' => $shipment5->id,
            'description' => 'Cotton Denim Fabric Rolls',
            'quantity' => 150,
            'unit' => 'rolls',
            'weight_kg' => 4500.00,
            'dimensions' => '150x30x30 cm',
            'hs_code' => '5209.42',
        ]);

        TrackingEvent::create([
            'shipment_id' => $shipment5->id,
            'status' => Shipment::STATUS_CREATED,
            'event_time' => $now->copy()->subHours(5),
            'location_id' => $locationModels['IDSUB']->id,
            'location_name' => 'Port of Tanjung Perak, Surabaya',
            'latitude' => -7.1994,
            'longitude' => 112.7303,
            'description' => 'Booking accepted. Awaiting inland pickup.',
            'is_exception' => false,
            'created_by' => $operator->id,
        ]);


        // 5. Notifications
        Notification::create([
            'user_id' => $customer1->id,
            'title' => 'Customs Hold Alert on Shipment CT-2026-SE01',
            'message' => 'Customs officers at Port Said requested verification for your shipment. ETA adjusted +14h.',
            'type' => 'EXCEPTION_RAISED',
            'link' => "/shipments/{$shipment1->id}",
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $customer2->id,
            'title' => 'Weather Deviation Alert on Shipment CT-2026-AS02',
            'message' => 'Severe weather encountered in Pacific Ocean corridor. Arrival delayed by 26h.',
            'type' => 'DELAY_ALERT',
            'link' => "/shipments/{$shipment2->id}",
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $customer2->id,
            'title' => 'Shipment Delivered: CT-2026-AU03',
            'message' => 'Your shipment #CT-2026-AU03 has been successfully delivered at Port of Sydney.',
            'type' => 'STATUS_CHANGE',
            'link' => "/shipments/{$shipment3->id}",
            'is_read' => true,
        ]);

        // 6. Audit Logs
        AuditLog::create([
            'user_id' => $admin->id,
            'user_name' => $admin->name,
            'action' => 'SYSTEM_INIT',
            'auditable_type' => 'System',
            'auditable_id' => null,
            'old_values' => null,
            'new_values' => ['system' => 'CargoTrace Initialized with Default Carriers & Ports'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            'created_at' => $now->copy()->subDays(10),
        ]);

        AuditLog::create([
            'user_id' => $operator->id,
            'user_name' => $operator->name,
            'action' => 'EXCEPTION_RAISED',
            'auditable_type' => ShipmentException::class,
            'auditable_id' => 1,
            'old_values' => null,
            'new_values' => ['shipment' => 'CT-2026-SE01', 'type' => 'CUSTOMS_HOLD', 'severity' => 'MEDIUM'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            'created_at' => $now->copy()->subHours(8),
        ]);
    }
}
