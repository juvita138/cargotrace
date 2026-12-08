# CargoTrace - Global Shipment Visibility & Tracking Platform

[![Laravel 11](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://php.net)
[![MySQL 8 / MariaDB](https://img.shields.io/badge/MySQL-8%2B%20%7C%20MariaDB-orange.svg)](https://mariadb.org)
[![Tests Passing](https://img.shields.io/badge/PHPUnit%20Tests-46%20Passed%20(196%20assertions)-brightgreen.svg)]()
[![License](https://img.shields.io/badge/License-MIT-green.svg)]()

> **Final Project Brief & Implementation** &bull; Web Programming 2 (UAS)  
> Built as an enterprise-grade software engineering portfolio project demonstrating lifecycle business rules, RESTful API architecture, OpenStreetMap GIS mapping, external weather API integration, and comprehensive test-driven verification.

---

## 1. Problem & Solution Overview

### The Problem
* **Fragmented Visibility**: Global shipping milestones and cargo status updates are scattered across forwarders, carriers, and customs agents without unified access.
* **Lack of Historical Traceability**: Consignees and customers are unaware of actual transit routes, checkpoint timestamps, and location coordinates.
* **Undetected Exceptions**: Disruptions such as customs inspections, severe storms, or port congestions are not raised centrally or evaluated for delay impact.
* **Operational Blind Spots**: Logistics coordinators lack a centralized dashboard to prioritize delayed consignments and resolve exceptions proactively.

### The CargoTrace Solution
* **Full Shipment Lifecycle Management**: Controlled status transitions (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`) enforced via backend business service validation.
* **Chronological Tracking & Map Visualization**: Non-destructive historical checkpoint recording with interactive GIS mapping (Leaflet.js + OpenStreetMap) and polyline transit corridors.
* **Deterministic ETA & Delay Engine**: Real-time evaluation of estimated arrival vs. contract SLA with customizable group threshold severity levels (`LOW`, `MEDIUM`, `HIGH`).
* **Exception Lifecycle Management**: Logging and resolution workflows for `CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, `DAMAGED`, `MISROUTED`, and `DOCUMENTATION_ISSUE`.
* **Multi-Role Security & Audit Trail**: Role-Based Access Control (Admin, Operator, Customer) with comprehensive audit logging and in-app event notifications.

---

## 2. System Architecture & Engineering Design

CargoTrace strictly decouples HTTP delivery mechanics from core business rules via a dedicated **Service Layer**:

```
[Browser / Web Client / Mobile Apps / Postman]
                       │
                       ▼
         [Routing & Auth Middleware]
      (Sanctum API Token / Web Session)
                       │
                       ▼
       [Controllers / Form Requests]
  (StoreShipmentRequest, CarrierRequest, etc.)
                       │
                       ▼
             [Core Service Layer]
   ├── ShipmentService (Lifecycle & Transitions)
   ├── TrackingService (Chronological Events)
   ├── EtaService      (Deterministic Delay Rules)
   ├── ExceptionService(Disruptions & Resolution)
   ├── WeatherService  (External Open-Meteo API)
   └── AuditService    (Tamper-evident Security Log)
                       │
                       ▼
         [Eloquent Models & MySQL DB]
 (Users, Shipments, Items, TrackingEvents, Exceptions)
```

---

## 3. Entity-Relationship Data Model (ERD)

```
 +--------------------+       1:N       +----------------------------+
 |       users        | <-------------- |         shipments          |
 +--------------------+ (Customer)      +----------------------------+
 | id (PK)            |                 | id (PK)                    |
 | name               |                 | shipment_number (UQ)       |
 | email (UQ)         |                 | reference_number           |
 | password           |                 | user_id (FK -> users)      |
 | role (enum)        |                 | carrier_id (FK -> carriers)|
 | company            |                 | origin_id (FK -> locations)|
 | phone              |                 | dest_id (FK -> locations)  |
 +--------------------+                 | cargo_type                 |
          │                             | weight_kg / volume_cbm     |
          │ 1:N                         | expected_departure/arrival |
          ▼                             | actual_departure/arrival   |
 +--------------------+                 | current_status (enum)      |
 |   notifications    |                 | delay_status / delay_hours |
 +--------------------+                 | delay_severity (enum)      |
                                        +----------------------------+
                                          │      │            │
                  ┌───────────────────────┘      │ 1:N        │ 1:N
             1:N  ▼                              ▼            ▼
 +------------------------+      +-------------------+ +--------------------+
 |     shipment_items     |      |  tracking_events  | | shipment_exceptions|
 +------------------------+      +-------------------+ +--------------------+
 | id (PK)                |      | id (PK)           | | id (PK)            |
 | shipment_id (FK)       |      | shipment_id (FK)  | | shipment_id (FK)   |
 | description            |      | status            | | exception_type     |
 | quantity / unit        |      | event_time        | | severity           |
 | weight_kg              |      | location_name     | | status (OPEN/etc.) |
 | dimensions / hs_code   |      | latitude/longitude| | detected_at        |
 +------------------------+      | is_exception      | | resolved_at        |
                                 +-------------------+ | resolution_notes   |
                                                       +--------------------+
```

### Data Dictionary Summary
1. **users**: Admin (`admin`), Logistics Operator (`operator`), Consignee Customer (`customer`).
2. **carriers**: Logistics shipping lines, mode (`SEA`, `AIR`, `LAND`, `RAIL`, `MULTIMODAL`), carrier code (`MAEU`, `DHLA`, `MSCU`, `EGLV`, `FDXC`).
3. **locations**: Origin/Destination ports, UN/LOCODE (`IDTPP`, `NLRTM`, `SGSIN`, `USLAX`, `AUSYD`, `DEFRA`, `IDCGK`, `IDSUB`) with geographic coordinates.
4. **shipments**: Core consignment header with SLA dates, actual dates, lifecycle status, weight, and delay severity.
5. **shipment_items**: Manifest item details, quantity, dimensions, and tariff HS classification codes.
6. **tracking_events**: Historical non-destructive event log with checkpoint timestamps, status, coordinates, and exception flag.
7. **shipment_exceptions**: Disruption records detailing exception category, severity level, detection time, and operational resolution audit.
8. **audit_logs**: Immutable audit recording actor identity, action type, old state, new state, IP address, and user agent.
9. **notifications**: In-app notifications alerting customers and operators of state transitions and delay exceptions.

---

## 4. Business Rules & Scenarios

### Lifecycle Status Validation (Slide 06)
* Allowed forward transition progression:  
  `CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`
* Terminal status `DELIVERED` cannot be reverted back to prior stages (`InvalidStatusTransitionException` thrown by backend).
* Cancellation is permitted only from non-terminal states.

### Deterministic Delay Rules (Slide 08 & Slide 23)
* If `estimated_arrival > expected_arrival`:
  * `delay_hours = round((estimated_arrival - expected_arrival) / 3600)`
  * `delay_status = 'DELAYED'`
  * Severity Threshold:
    * `0 < delay_hours <= 6`: `LOW`
    * `6 < delay_hours <= 24`: `MEDIUM`
    * `delay_hours > 24`: `HIGH`
  * Group scenario parameter customization is supported (e.g., Group A: 12h threshold, Group B: 18h threshold, Group C: 24h threshold).
* If `estimated_arrival <= expected_arrival`:
  * `delay_status = 'ON_TIME'`, `delay_hours = 0`, `delay_severity = 'NONE'`.

### Pre-loaded Realistic Group Scenarios
1. **Scenario 1 (Group A)**: `CT-2026-SE01` &bull; Southeast Asia &rarr; Europe (Jakarta to Rotterdam via Suez Canal) &bull; Carrier: Maersk Line &bull; Exception: `CUSTOMS_HOLD` at Port Said &bull; Delay: +14h (`MEDIUM`).
2. **Scenario 2 (Group B)**: `CT-2026-AS02` &bull; Asia &rarr; North America (Singapore to Los Angeles Trans-Pacific) &bull; Carrier: Evergreen Marine &bull; Exception: `WEATHER_DELAY` &bull; Delay: +26h (`HIGH`).
3. **Scenario 3 (Group C)**: `CT-2026-AU03` &bull; Southeast Asia &rarr; Australia (Jakarta to Sydney) &bull; Carrier: MSC &bull; Status: `DELIVERED` &bull; On-Time complete delivery.
4. **Scenario 4**: `CT-2026-EU04` &bull; Frankfurt &rarr; Jakarta &bull; Air Cargo &bull; Carrier: DHL &bull; Cold-chain biopharmaceuticals.

---

## 5. Demo Credentials

Guests are directed to the login page when visiting the application or a protected
page. Use **Create an account** on the login screen to register a customer account;
web registration does not allow choosing an administrator or operator role.

The following locally seeded demo accounts can be entered manually on the login page:

| Role | Email | Password | Access Scope |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@cargotrace.test` | `password123` | Manage shipments, view payment status and payment report, manage carriers/locations, view audit log |
| **Logistics Operator** | `operator@cargotrace.test` | `password123` | Manage shipments, view payment status, record checkpoints, resolve exceptions |
| **Customer (Consignee)** | `customer@cargotrace.test` | `password123` | View and pay own consignments using an available currency; view tracking and alerts |
| **Customer 2** | `customer2@cargotrace.test` | `password123` | Alternate customer for testing strict authorization isolation |

On a paid shipment's detail page, administrators can review the actual paid amount
and its equivalents in the active currencies. Other-currency equivalents use the
current exchange rates stored in the database.
The admin sidebar also includes **Payment Reports**, with aggregate currency totals
and shipment-by-shipment payment history. Visitors must sign in before accessing it.

---

## 6. REST API Contract & Endpoints

All authenticated endpoints accept `Authorization: Bearer <token>` and `Accept: application/json`.

| Method | Endpoint | Description | Auth Required |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Register new customer account | Public |
| `POST` | `/api/login` | Authenticate and obtain Sanctum API token | Public |
| `POST` | `/api/logout` | Revoke active Sanctum token | Sanctum |
| `GET` | `/api/user` | Retrieve authenticated profile | Sanctum |
| `GET` | `/api/shipments` | List consignments with search & filters | Sanctum |
| `POST` | `/api/shipments` | Create new shipment with items | Operator / Admin |
| `GET` | `/api/shipments/{id}` | Detailed shipment manifest & timeline | Sanctum (Scoped) |
| `PUT/PATCH` | `/api/shipments/{id}` | Update shipment parameters & status | Operator / Admin |
| `DELETE` | `/api/shipments/{id}` | Permanently delete shipment | Admin |
| `GET` | `/api/shipments/{id}/tracking` | Retrieve chronological tracking history | Sanctum (Scoped) |
| `POST` | `/api/shipments/{id}/tracking` | Append new tracking checkpoint | Operator / Admin |
| `GET` | `/api/shipments/{id}/exceptions`| List shipment exceptions | Sanctum (Scoped) |
| `POST` | `/api/shipments/{id}/exceptions`| Raise new disruption exception | Operator / Admin |
| `PATCH` | `/api/exceptions/{id}` | Resolve active exception | Operator / Admin |
| `GET` | `/api/carriers` | List registered carriers | Sanctum |
| `POST` | `/api/carriers` | Register carrier line | Admin |
| `GET` | `/api/locations` | List origin/destination locations | Sanctum |
| `POST` | `/api/locations` | Register new location node | Admin |
| `GET` | `/api/weather` | Fetch live weather for coordinates | Sanctum |

A ready-to-import Postman Collection is provided at:  
[`cargotrace.postman_collection.json`](file:///C:/Users/User/.gemini/antigravity/scratch/cargotrace/cargotrace.postman_collection.json)

---

## 7. Setup & Installation Instructions

### Prerequisites
* PHP 8.2+ with extensions: `pdo_mysql`, `curl`, `mbstring`, `zip`, `fileinfo`
* Composer 2.x
* MySQL 8+ or MariaDB 10.4+
* Web browser with JavaScript enabled

### Installation Steps
```bash
# 1. Clone repository / navigate to project directory
cd cargotrace

# 2. Install PHP backend dependencies
composer install

# 3. Configure environment settings
cp .env.example .env
php artisan key:generate

# 4. Configure MySQL Database in .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=cargotrace
# DB_USERNAME=root
# DB_PASSWORD=
# DB_COLLATION=utf8mb4_unicode_ci

# 5. Run database migrations and seed realistic demo data
php artisan migrate:fresh --seed

# 6. Launch development server
php artisan serve
```

The web application is immediately accessible at: **`http://127.0.0.1:8000`**

---

## 8. Deploying to Railway

The `.railway/railway.ts` file defines a Railway app service connected to the
`master` branch and a managed MySQL database. It builds the frontend assets,
runs pending migrations before each deployment, and uses `/up` as its health
check.

1. Push this repository to GitHub and create or select a Railway project and
   environment. Generate an application key locally with
   `php artisan key:generate --show`, then add it as the environment's shared
   `APP_KEY` variable in Railway.
2. Install the Railway CLI, authenticate, and link this directory to that
   Railway project and environment:
   ```bash
   railway login
   railway link
   ```
3. Preview the infrastructure changes with `railway config plan`. Review the
   plan, then run `railway config apply` to create the app and MySQL services.
4. Once Railway assigns the app a public HTTPS domain, set `APP_URL` to that
   URL in the app service's variables. Deploy and verify the service's `/up`
   health check.

Never commit `.env`, `APP_KEY`, database credentials, or other secrets. The
deployment runs migrations but deliberately does not seed demo accounts or
data; create production users with unique, strong passwords. Database-backed
sessions and cache are enabled so they survive app restarts.

---

## 9. Automated Testing & Verification

CargoTrace includes a comprehensive automated test suite verifying authentication, authorization, business rules, tracking events, exceptions, external integrations, and REST API contracts.

### Running Tests
```bash
php artisan test
```

### Test Evidence
```text
PASS  Tests\Unit\ExampleTest
✓ that true is true

PASS  Tests\Feature\ApiShipmentTest
✓ api shipments index requires authentication
✓ authenticated operator can list shipments
✓ api search filters and paginates shipments
✓ operator can create shipment via api
✓ operator can add tracking event via api
✓ api rejects and audits invalid tracking transition
✓ operator can raise and resolve exception via api

PASS  Tests\Feature\AuthTest
✓ user can view login page
✓ home page redirects guests to login
✓ guest can view registration page
✓ customer can create an account without assigning a privileged role
✓ registration requires matching password confirmation
✓ user can login with valid credentials
✓ user cannot login with invalid credentials
✓ unauthenticated user cannot access shipments
✓ api login returns sanctum token
✓ api login with invalid credentials returns 401

PASS  Tests\Feature\EtaDelayRuleTest
✓ shipment on time when estimated equals expected
✓ low severity delay between 1 and 6 hours
✓ fractional delay is rounded to the nearest hour
✓ medium severity delay between 7 and 24 hours
✓ high severity delay above 24 hours
✓ custom scenario threshold evaluation

PASS  Tests\Feature\ExampleTest
✓ login page returns successful response
✓ unauthenticated dashboard redirects to login

PASS  Tests\Feature\ExceptionManagementTest
✓ operator can raise exception
✓ operator can resolve exception

PASS  Tests\Feature\MultiCurrencyPaymentTest
✓ currency payment scenarios and authorization checks
✓ admin and operator only see payment status
✓ admin sees paid amounts in all active currencies
✓ admin payment report summarizes paid amounts and is admin only

PASS  Tests\Feature\ExternalServiceTest
✓ weather service handles successful api response
✓ weather service gracefully falls back on timeout or error

PASS  Tests\Feature\ShipmentLifecycleTest
✓ operator can create shipment
✓ customer cannot create shipment
✓ valid lifecycle status transitions
✓ invalid status update is rejected and audited
✓ customer cannot view another customers shipment
✓ authorized user can view shipment details

PASS  Tests\Feature\TrackingEventTest
✓ add tracking event does not overwrite previous events
✓ adding tracking event notifies customer
✓ invalid tracking transition is rejected and audited

Tests:    46 passed (196 assertions)
```

---

## 10. Third-Party Libraries & Attributions

* **Laravel Framework**: MIT License &bull; Taylor Otwell & Laravel Community
* **Leaflet.js**: BSD 2-Clause License &bull; Vladimir Agafonkin & Leaflet contributors
* **OpenStreetMap Data & Tiles**: &copy; OpenStreetMap contributors &bull; ODbL / CC-BY-SA
* **Chart.js**: MIT License &bull; Chart.js contributors
* **Open-Meteo Weather API**: Open weather data under Non-Commercial / Attribution license
* **Tailwind CSS**: MIT License &bull; Tailwind Labs, Inc.
