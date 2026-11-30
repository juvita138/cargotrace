-- CargoTrace MySQL Dump
-- Generated for phpMyAdmin / InfinityFree import

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_21_050819_create_personal_access_tokens_table', 1),
(5, '2026_11_21_060001_create_carriers_table', 1),
(6, '2026_11_21_060002_create_locations_table', 1),
(7, '2026_11_21_060003_create_shipments_table', 1),
(8, '2026_11_21_060004_create_shipment_items_table', 1),
(9, '2026_11_21_060005_create_tracking_events_table', 1),
(10, '2026_11_21_060006_create_shipment_exceptions_table', 1),
(11, '2026_11_21_060007_create_notifications_table', 1),
(12, '2026_11_21_060008_create_audit_logs_table', 1),
(13, '2026_11_30_070001_create_currencies_table', 1),
(14, '2026_11_30_070002_add_payment_and_currency_columns_to_shipments_table', 1),
(15, '2026_11_30_080001_add_latitude_longitude_to_shipments_table', 1);

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT 'customer',
  `company` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(255) DEFAULT NULL,
  `email_verified_at` TIMESTAMP NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `role`, `company`, `phone`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Alexander Vance (Global Admin)', 'admin@cargotrace.test', 'admin', 'CargoTrace Global Logistics Ltd.', '+62 811-9876-0001', NULL, '$2y$12$TBdJbCLvRgKlMcJpEj3sMuGwbCD1Mi9CB0xT3t8fqYOynVGcwkgPq', NULL, '2026-11-30 20:03:04', '2026-11-30 20:03:04'),
(2, 'Sarah Jenkins (Logistics Operator)', 'operator@cargotrace.test', 'operator', 'CargoTrace Operations Hub', '+62 812-4455-0002', NULL, '$2y$12$xuCkW8F8LAG2c3HaPx9rLOUe4JbEBvWJUJwQjPJYJyQL34Fzloiz6', NULL, '2026-11-30 20:03:04', '2026-11-30 20:03:04'),
(3, 'Hendra Setiawan', 'customer@cargotrace.test', 'customer', 'PT Global Elektronik Nusantara', '+62 813-7788-0003', NULL, '$2y$12$YLcgVT35sAJgRns8wEoCiOXF2Siv6c/yMRfjaNv6n5W0hmy9xW8PC', NULL, '2026-11-30 20:03:04', '2026-11-30 20:03:04'),
(4, 'Bambang Kusuma', 'customer2@cargotrace.test', 'customer', 'PT Agro Pacific Commodities', '+62 815-1122-0004', NULL, '$2y$12$tnazaFiCtlR2Rf1f2n83meOPP3bTSB67iDvjBefe2Iyr/Hmnjovai', NULL, '2026-11-30 20:03:05', '2026-11-30 20:03:05');

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `ip_address` VARCHAR(255) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `payload` TEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` TEXT NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(255) NOT NULL,
  `payload` TEXT NOT NULL,
  `attempts` INT NOT NULL,
  `reserved_at` INT DEFAULT NULL,
  `available_at` INT NOT NULL,
  `created_at` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL,
  `failed_jobs` INT NOT NULL,
  `failed_job_ids` TEXT NOT NULL,
  `options` TEXT DEFAULT NULL,
  `cancelled_at` INT DEFAULT NULL,
  `created_at` INT NOT NULL,
  `finished_at` INT DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` TEXT NOT NULL,
  `queue` TEXT NOT NULL,
  `payload` TEXT NOT NULL,
  `exception` TEXT NOT NULL,
  `failed_at` TIMESTAMP NULL NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` VARCHAR(255) NOT NULL,
  `tokenable_id` BIGINT UNSIGNED NOT NULL,
  `name` TEXT NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `abilities` TEXT DEFAULT NULL,
  `last_used_at` TIMESTAMP NULL,
  `expires_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`, `tokenable_id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `carriers`;
CREATE TABLE `carriers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `code` VARCHAR(255) NOT NULL,
  `contact_email` VARCHAR(255) DEFAULT NULL,
  `contact_phone` VARCHAR(255) DEFAULT NULL,
  `mode` VARCHAR(255) NOT NULL DEFAULT 'SEA',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carriers_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `carriers` (`id`, `name`, `code`, `contact_email`, `contact_phone`, `mode`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'A.P. Moller - Maersk Line', 'MAEU', 'operations@maersk.com', '+45 3363 3363', 'SEA', 1, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(2, 'DHL Global Forwarding', 'DHLA', 'cargo.support@dhl.com', '+49 228 1820', 'AIR', 1, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(3, 'MSC Mediterranean Shipping Company', 'MSCU', 'info@msc.com', '+41 22 703 8888', 'SEA', 1, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(4, 'Evergreen Marine Corporation', 'EGLV', 'csd@evergreen-marine.com', '+886 2 2505 7766', 'SEA', 1, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(5, 'FedEx Trade & Air Cargo', 'FDXC', 'express@fedex.com', '+1 800 463 3339', 'AIR', 1, '2026-11-30 20:03:05', '2026-11-30 20:03:05');

DROP TABLE IF EXISTS `locations`;
CREATE TABLE `locations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `code` VARCHAR(255) NOT NULL,
  `city` VARCHAR(255) NOT NULL,
  `country` VARCHAR(255) NOT NULL,
  `latitude` DECIMAL(15,2) NOT NULL,
  `longitude` DECIMAL(15,2) NOT NULL,
  `type` VARCHAR(255) NOT NULL DEFAULT 'PORT',
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `locations_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `locations` (`id`, `name`, `code`, `city`, `country`, `latitude`, `longitude`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Port of Tanjung Priok', 'IDTPP', 'Jakarta', 'Indonesia', -6.1022, 106.8833, 'PORT', '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(2, 'Port of Singapore', 'SGSIN', 'Singapore', 'Singapore', 1.2644, 103.822, 'PORT', '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(3, 'Port of Rotterdam', 'NLRTM', 'Rotterdam', 'Netherlands', 51.9054, 4.4666, 'PORT', '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(4, 'Port of Los Angeles', 'USLAX', 'Los Angeles', 'United States', 33.7431, -118.2673, 'PORT', '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(5, 'Port of Sydney', 'AUSYD', 'Sydney', 'Australia', -33.8688, 151.2093, 'PORT', '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(6, 'Soekarno-Hatta Air Freight Terminal', 'IDCGK', 'Tangerang', 'Indonesia', -6.1275, 106.6537, 'AIRPORT', '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(7, 'Frankfurt CargoCity South', 'DEFRA', 'Frankfurt', 'Germany', 50.0379, 8.5622, 'AIRPORT', '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(8, 'Port of Tanjung Perak', 'IDSUB', 'Surabaya', 'Indonesia', -7.1994, 112.7303, 'PORT', '2026-11-30 20:03:05', '2026-11-30 20:03:05');

DROP TABLE IF EXISTS `shipments`;
CREATE TABLE `shipments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_number` VARCHAR(255) NOT NULL,
  `reference_number` VARCHAR(255) DEFAULT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `carrier_id` BIGINT UNSIGNED NOT NULL,
  `origin_id` BIGINT UNSIGNED NOT NULL,
  `destination_id` BIGINT UNSIGNED NOT NULL,
  `cargo_type` VARCHAR(255) NOT NULL,
  `weight_kg` DECIMAL(15,2) NOT NULL DEFAULT '0',
  `volume_cbm` DECIMAL(15,2) NOT NULL DEFAULT '0',
  `expected_departure` TIMESTAMP NULL NOT NULL,
  `actual_departure` TIMESTAMP NULL,
  `expected_arrival` TIMESTAMP NULL NOT NULL,
  `estimated_arrival` TIMESTAMP NULL NOT NULL,
  `actual_arrival` TIMESTAMP NULL,
  `current_status` VARCHAR(255) NOT NULL DEFAULT 'CREATED',
  `delay_status` VARCHAR(255) NOT NULL DEFAULT 'ON_TIME',
  `delay_hours` INT NOT NULL DEFAULT '0',
  `delay_severity` VARCHAR(255) NOT NULL DEFAULT 'NONE',
  `delay_reason` VARCHAR(255) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `total_cost` DECIMAL(15,2) NOT NULL DEFAULT '15000000',
  `currency_code` VARCHAR(255) DEFAULT NULL,
  `exchange_rate` DECIMAL(15,2) DEFAULT NULL,
  `paid_amount` DECIMAL(15,2) DEFAULT NULL,
  `payment_status` VARCHAR(255) NOT NULL DEFAULT 'UNPAID',
  `payment_method` VARCHAR(255) DEFAULT NULL,
  `paid_at` TIMESTAMP NULL,
  `latitude` DECIMAL(15,2) DEFAULT NULL,
  `longitude` DECIMAL(15,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shipments_shipment_number_unique` (`shipment_number`),
  KEY `shipments_reference_number_index` (`reference_number`),
  KEY `shipments_current_status_index` (`current_status`),
  KEY `shipments_delay_status_index` (`delay_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `shipments` (`id`, `shipment_number`, `reference_number`, `user_id`, `carrier_id`, `origin_id`, `destination_id`, `cargo_type`, `weight_kg`, `volume_cbm`, `expected_departure`, `actual_departure`, `expected_arrival`, `estimated_arrival`, `actual_arrival`, `current_status`, `delay_status`, `delay_hours`, `delay_severity`, `delay_reason`, `notes`, `created_at`, `updated_at`, `total_cost`, `currency_code`, `exchange_rate`, `paid_amount`, `payment_status`, `payment_method`, `paid_at`, `latitude`, `longitude`) VALUES
(1, 'CT-2026-SE01', 'BL-MAEU-849201', 3, 1, 1, 3, 'Consumer Electronics & Display Modules', 18450, 54.2, '2026-11-24 20:03:05', '2026-11-24 22:03:05', '2026-12-05 14:00:00', '2026-12-06 04:00:00', NULL, 'IN_TRANSIT', 'DELAYED', 14, 'MEDIUM', 'Estimated arrival exceeds expected delivery by 14 hour(s).', 'Route: Jakarta -> Singapore Strait -> Suez Canal -> Port of Rotterdam. Priority commercial cargo.', '2026-11-30 20:03:05', '2026-11-30 20:03:05', 15000000, NULL, NULL, NULL, 'UNPAID', NULL, NULL, NULL, NULL),
(2, 'CT-2026-AS02', 'BL-EGLV-993810', 4, 4, 2, 4, 'Precision Automotive Transmissions & EV Motors', 24100, 62, '2026-11-22 20:03:05', '2026-11-22 20:03:05', '2026-12-03 18:00:00', '2026-12-04 20:00:00', NULL, 'IN_TRANSIT', 'DELAYED', 26, 'HIGH', 'Estimated arrival exceeds expected delivery by 26 hour(s).', 'Trans-Pacific maritime crossing. Subject to North Pacific low pressure storm bypass.', '2026-11-30 20:03:05', '2026-11-30 20:03:05', 15000000, NULL, NULL, NULL, 'UNPAID', NULL, NULL, NULL, NULL),
(3, 'CT-2026-AU03', 'BL-MSCU-481903', 4, 3, 1, 5, 'Premium Arabica Coffee Beans & Spices', 14200, 42.5, '2026-11-18 20:03:05', '2026-11-18 20:03:05', '2026-11-28 10:00:00', '2026-11-28 10:00:00', '2026-11-28 06:00:00', 'DELIVERED', 'ON_TIME', 0, 'NONE', NULL, 'Reefer container set at constant +18C. Direct maritime transit.', '2026-11-30 20:03:05', '2026-11-30 20:03:05', 15000000, NULL, NULL, NULL, 'UNPAID', NULL, NULL, NULL, NULL),
(4, 'CT-2026-EU04', 'AWB-DHLA-772910', 3, 2, 7, 6, 'Temperature-controlled Biopharmaceuticals & Vaccines', 1250, 6.8, '2026-11-30 10:03:05', '2026-11-30 10:03:05', '2026-12-01 10:03:05', '2026-12-01 10:03:05', NULL, 'PICKED_UP', 'ON_TIME', 0, 'NONE', NULL, 'Requires active dry-ice temperature monitoring at -20C.', '2026-11-30 20:03:05', '2026-11-30 20:03:05', 15000000, NULL, NULL, NULL, 'UNPAID', NULL, NULL, NULL, NULL),
(5, 'CT-2026-DM05', 'DO-FEDX-119283', 3, 5, 8, 1, 'Textiles & Industrial Garments', 4500, 18, '2026-12-01 20:03:05', NULL, '2026-12-03 20:03:05', '2026-12-03 20:03:05', NULL, 'BOOKED', 'ON_TIME', 0, 'NONE', NULL, 'Inter-island freight consolidation.', '2026-11-30 20:03:05', '2026-11-30 20:03:05', 15000000, NULL, NULL, NULL, 'UNPAID', NULL, NULL, NULL, NULL);

DROP TABLE IF EXISTS `shipment_items`;
CREATE TABLE `shipment_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `quantity` INT NOT NULL DEFAULT '1',
  `unit` VARCHAR(255) NOT NULL DEFAULT 'cartons',
  `weight_kg` DECIMAL(15,2) NOT NULL DEFAULT '0',
  `dimensions` VARCHAR(255) DEFAULT NULL,
  `hs_code` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `shipment_items` (`id`, `shipment_id`, `description`, `quantity`, `unit`, `weight_kg`, `dimensions`, `hs_code`, `created_at`, `updated_at`) VALUES
(1, 1, '4K Ultra-HD OLED Smart Displays (55-inch)', 240, 'cartons', 7200, '140x25x90 cm', '8528.52', '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(2, 1, 'Solid State Drive Modules NVMe 2TB', 1200, 'boxes', 2400, '40x30x20 cm', '8471.70', '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(3, 2, 'Electric Vehicle Powertrain Drive Units', 80, 'pallets', 19500, '120x100x120 cm', '8708.99', '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(4, 3, 'Toraja Single Origin Green Coffee Beans (Jute Bags)', 200, 'bags', 12000, '100x60x40 cm', '0901.11', '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(5, 4, 'Insulin Biosimilar Ampoules (Cryogenic Pallet)', 5000, 'vials', 1250, '120x80x110 cm', '3004.31', '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(6, 5, 'Cotton Denim Fabric Rolls', 150, 'rolls', 4500, '150x30x30 cm', '5209.42', '2026-11-30 20:03:05', '2026-11-30 20:03:05');

DROP TABLE IF EXISTS `tracking_events`;
CREATE TABLE `tracking_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `event_time` TIMESTAMP NULL NOT NULL,
  `location_id` BIGINT UNSIGNED DEFAULT NULL,
  `location_name` VARCHAR(255) NOT NULL,
  `latitude` DECIMAL(15,2) DEFAULT NULL,
  `longitude` DECIMAL(15,2) DEFAULT NULL,
  `description` TEXT NOT NULL,
  `is_exception` TINYINT(1) NOT NULL DEFAULT '0',
  `created_by` INT DEFAULT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `tracking_events_event_time_index` (`event_time`),
  KEY `tracking_events_is_exception_index` (`is_exception`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tracking_events` (`id`, `shipment_id`, `status`, `event_time`, `location_id`, `location_name`, `latitude`, `longitude`, `description`, `is_exception`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'CREATED', '2026-11-23 20:03:05', 1, 'Port of Tanjung Priok, Jakarta', -6.1022, 106.8833, 'Cargo booked and export documentation submitted.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(2, 1, 'PICKED_UP', '2026-11-24 20:03:05', 1, 'Tanjung Priok Container Terminal 1', -6.1022, 106.8833, 'Container loaded onto vessel Maersk Mc-Kinney Moller.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(3, 1, 'IN_TRANSIT', '2026-11-26 20:03:05', 2, 'Port of Singapore Transshipment Hub', 1.2644, 103.822, 'Arrived at Singapore for feeder transshipment and refueling.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(4, 1, 'IN_TRANSIT', '2026-11-28 20:03:05', NULL, 'Gulf of Aden / Red Sea Approach', 12.7855, 45.0187, 'Navigating Red Sea corridor under naval escort convoy.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(5, 1, 'EXCEPTION', '2026-11-30 12:03:05', NULL, 'Port Said Transit Anchorage', 31.2653, 32.3019, '[EXCEPTION - CUSTOMS_HOLD] Extended customs regulatory security audit for dual-use tech manifests.', 1, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(6, 2, 'CREATED', '2026-11-20 20:03:05', 2, 'Jurong Port, Singapore', 1.2644, 103.822, 'Booking confirmed with Evergreen Marine.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(7, 2, 'PICKED_UP', '2026-11-22 20:03:05', 2, 'Port of Singapore Berth 4', 1.2644, 103.822, 'Loaded aboard Evergreen Ever Golden vessel.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(8, 2, 'IN_TRANSIT', '2026-11-25 20:03:05', NULL, 'Mid-Pacific Ocean Waypoint', 28.52, 165.41, 'Cruising North Pacific route at 19.5 knots.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(9, 2, 'EXCEPTION', '2026-11-30 04:03:05', NULL, 'East Pacific Weather Route Divergence', 32.1, -140.25, '[EXCEPTION - WEATHER_DELAY] Severe cyclonic storm in Eastern Pacific forced 300 NM southern deviation.', 1, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(10, 3, 'CREATED', '2026-11-16 20:03:05', 1, 'Tanjung Priok Logistics Center', -6.1022, 106.8833, 'Phytosanitary inspection cleared. Shipment registered.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(11, 3, 'PICKED_UP', '2026-11-18 20:03:05', 1, 'Port of Tanjung Priok, Jakarta', -6.1022, 106.8833, 'Container loaded aboard MSC Sydney Express.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(12, 3, 'IN_TRANSIT', '2026-11-23 20:03:05', NULL, 'Timor Sea / Northern Australia Basin', -12.14, 128.55, 'In transit through Timor Sea without weather disruptions.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(13, 3, 'DELIVERED', '2026-11-28 06:00:00', 5, 'Port of Sydney (Port Botany Terminal)', -33.8688, 151.2093, 'Container successfully offloaded, customs cleared, and signed off by consignee.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(14, 4, 'CREATED', '2026-11-30 02:03:05', 7, 'Frankfurt CargoCity South', 50.0379, 8.5622, 'Cold chain storage verified and airway bill issued.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(15, 4, 'PICKED_UP', '2026-11-30 10:03:05', 7, 'Frankfurt Airport Terminal 2 Cargo', 50.0379, 8.5622, 'Loaded into Boeing 777-200F climate-controlled main cargo hold.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(16, 5, 'CREATED', '2026-11-30 15:03:05', 8, 'Port of Tanjung Perak, Surabaya', -7.1994, 112.7303, 'Booking accepted. Awaiting inland pickup.', 0, 2, '2026-11-30 20:03:05', '2026-11-30 20:03:05');

DROP TABLE IF EXISTS `shipment_exceptions`;
CREATE TABLE `shipment_exceptions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `exception_type` VARCHAR(255) NOT NULL,
  `severity` VARCHAR(255) NOT NULL DEFAULT 'MEDIUM',
  `status` VARCHAR(255) NOT NULL DEFAULT 'OPEN',
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `detected_at` TIMESTAMP NULL NOT NULL,
  `resolved_at` TIMESTAMP NULL,
  `resolved_by` INT DEFAULT NULL,
  `resolution_notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `shipment_exceptions_exception_type_index` (`exception_type`),
  KEY `shipment_exceptions_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `shipment_exceptions` (`id`, `shipment_id`, `exception_type`, `severity`, `status`, `title`, `description`, `detected_at`, `resolved_at`, `resolved_by`, `resolution_notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'CUSTOMS_HOLD', 'MEDIUM', 'OPEN', 'Customs Manifest Audit at Port Said Transit Point', 'Customs officers requested additional export control certificate clarification for semiconductor batch. 14 hours transit delay expected.', '2026-11-30 12:03:05', NULL, NULL, NULL, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(2, 2, 'WEATHER_DELAY', 'HIGH', 'INVESTIGATING', 'Severe Pacific Low Pressure Storm Front', 'Vessel captain altered course to safeguard cargo from 8-meter swells, adding 26 hours to estimated arrival at Port of Los Angeles.', '2026-11-30 04:03:05', NULL, NULL, NULL, '2026-11-30 20:03:05', '2026-11-30 20:03:05');

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `type` VARCHAR(255) NOT NULL DEFAULT 'INFO',
  `link` VARCHAR(255) DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_is_read_index` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `link`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 3, 'Customs Hold Alert on Shipment CT-2026-SE01', 'Customs officers at Port Said requested verification for your shipment. ETA adjusted +14h.', 'EXCEPTION_RAISED', '/shipments/1', 1, '2026-11-30 20:03:05', '2026-11-30 20:08:38'),
(2, 4, 'Weather Deviation Alert on Shipment CT-2026-AS02', 'Severe weather encountered in Pacific Ocean corridor. Arrival delayed by 26h.', 'DELAY_ALERT', '/shipments/2', 0, '2026-11-30 20:03:05', '2026-11-30 20:03:05'),
(3, 4, 'Shipment Delivered: CT-2026-AU03', 'Your shipment #CT-2026-AU03 has been successfully delivered at Port of Sydney.', 'STATUS_CHANGE', '/shipments/3', 1, '2026-11-30 20:03:05', '2026-11-30 20:03:05');

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `user_name` VARCHAR(255) DEFAULT NULL,
  `action` VARCHAR(255) NOT NULL,
  `auditable_type` VARCHAR(255) NOT NULL,
  `auditable_id` BIGINT UNSIGNED DEFAULT NULL,
  `old_values` TEXT DEFAULT NULL,
  `new_values` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(255) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NULL NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `audit_logs_auditable_type_index` (`auditable_type`),
  KEY `audit_logs_auditable_id_index` (`auditable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'Alexander Vance (Global Admin)', 'SYSTEM_INIT', 'System', NULL, NULL, '{\"system\":\"CargoTrace Initialized with Default Carriers & Ports\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', '2026-11-20 20:03:05'),
(2, 2, 'Sarah Jenkins (Logistics Operator)', 'EXCEPTION_RAISED', 'App\\Models\\ShipmentException', 1, NULL, '{\"shipment\":\"CT-2026-SE01\",\"type\":\"CUSTOMS_HOLD\",\"severity\":\"MEDIUM\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', '2026-11-30 12:03:05'),
(3, 1, 'Alexander Vance (Global Admin)', 'WEB_LOGIN', 'App\\Models\\User', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818', '2026-11-30 20:03:22'),
(4, 1, 'Alexander Vance (Global Admin)', 'WEB_LOGIN', 'App\\Models\\User', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818', '2026-11-30 20:06:18'),
(5, 1, 'Alexander Vance (Global Admin)', 'WEB_LOGOUT', 'App\\Models\\User', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 20:08:21'),
(6, 3, 'Hendra Setiawan', 'WEB_LOGIN', 'App\\Models\\User', 3, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 20:08:24'),
(7, 3, 'Hendra Setiawan', 'WEB_LOGOUT', 'App\\Models\\User', 3, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 20:09:07'),
(8, 2, 'Sarah Jenkins (Logistics Operator)', 'WEB_LOGIN', 'App\\Models\\User', 2, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 20:09:11'),
(9, 1, 'Alexander Vance (Global Admin)', 'WEB_LOGIN', 'App\\Models\\User', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818', '2026-11-30 20:10:46'),
(10, 2, 'Sarah Jenkins (Logistics Operator)', 'WEB_LOGOUT', 'App\\Models\\User', 2, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 20:11:19'),
(11, 3, 'Hendra Setiawan', 'WEB_LOGIN', 'App\\Models\\User', 3, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 20:11:22'),
(12, 3, 'Hendra Setiawan', 'WEB_LOGOUT', 'App\\Models\\User', 3, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 20:13:03');

DROP TABLE IF EXISTS `currencies`;
CREATE TABLE `currencies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) DEFAULT NULL,
  `symbol` VARCHAR(255) NOT NULL,
  `exchange_rate` DECIMAL(15,2) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `currencies_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `currencies` (`id`, `code`, `name`, `symbol`, `exchange_rate`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'IDR', 'Indonesian Rupiah', 'Rp', 1, 1, '2026-11-30 20:03:04', '2026-11-30 20:03:04'),
(2, 'USD', 'United States Dollar', '$', 16000, 1, '2026-11-30 20:03:04', '2026-11-30 20:03:04'),
(3, 'SGD', 'Singapore Dollar', 'S$', 12000, 1, '2026-11-30 20:03:04', '2026-11-30 20:03:04'),
(4, 'MYR', 'Malaysian Ringgit', 'RM', 3600, 1, '2026-11-30 20:03:04', '2026-11-30 20:03:04');

SET FOREIGN_KEY_CHECKS=1;
