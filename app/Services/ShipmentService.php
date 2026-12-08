<?php

namespace App\Services;

use App\Exceptions\InvalidStatusTransitionException;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShipmentService
{
    /**
     * Allowed status transitions map.
     */
    protected array $allowedTransitions = [
        Shipment::STATUS_CREATED => [
            Shipment::STATUS_BOOKED,
            Shipment::STATUS_CANCELLED,
        ],
        Shipment::STATUS_BOOKED => [
            Shipment::STATUS_PICKED_UP,
            Shipment::STATUS_CANCELLED,
        ],
        Shipment::STATUS_PICKED_UP => [
            Shipment::STATUS_IN_TRANSIT,
            Shipment::STATUS_CANCELLED,
        ],
        Shipment::STATUS_IN_TRANSIT => [
            Shipment::STATUS_DELIVERED,
            Shipment::STATUS_CANCELLED,
        ],
        Shipment::STATUS_DELIVERED => [], // Terminal: cannot transition out
        Shipment::STATUS_CANCELLED => [], // Terminal: cannot transition out
    ];

    public function __construct(
        protected EtaService $etaService,
        protected AuditService $auditService
    ) {}

    /**
     * Validate if a transition from current to new status is allowed.
     */
    public function canTransition(string $currentStatus, string $newStatus): bool
    {
        if ($currentStatus === $newStatus) {
            return true;
        }

        $allowed = $this->allowedTransitions[$currentStatus] ?? [];

        return in_array($newStatus, $allowed, true);
    }

    /**
     * Create a new shipment with business validation and initial tracking event.
     */
    public function createShipment(array $data, ?User $actor = null): Shipment
    {
        return DB::transaction(function () use ($data, $actor) {
            if (empty($data['shipment_number'])) {
                $data['shipment_number'] = $this->generateShipmentNumber();
            }

            if (! isset($data['current_status'])) {
                $data['current_status'] = Shipment::STATUS_CREATED;
            }

            if (! isset($data['estimated_arrival']) && isset($data['expected_arrival'])) {
                $data['estimated_arrival'] = $data['expected_arrival'];
            }

            $shipment = new Shipment($data);
            $this->etaService->applyDelayEvaluation($shipment, false);
            $shipment->save();

            // Create items if provided
            if (! empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $shipment->items()->create($item);
                }
            }

            // Create initial tracking event
            $shipment->load('origin');
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status' => Shipment::STATUS_CREATED,
                'event_time' => $shipment->expected_departure ?? now(),
                'location_id' => $shipment->origin_id,
                'location_name' => $shipment->origin?->name ?? 'Origin Port',
                'latitude' => $shipment->origin?->latitude,
                'longitude' => $shipment->origin?->longitude,
                'description' => 'Shipment created and registered in CargoTrace system.',
                'is_exception' => false,
                'created_by' => $actor?->id,
            ]);

            // Create audit log
            $this->auditService->log(
                $actor,
                'CREATE',
                Shipment::class,
                $shipment->id,
                null,
                $shipment->toArray()
            );

            // Notify customer
            Notification::create([
                'user_id' => $shipment->user_id,
                'title' => "Shipment Registered ({$shipment->shipment_number})",
                'message' => "Your shipment #{$shipment->shipment_number} has been created and registered.",
                'type' => 'INFO',
                'link' => "/shipments/{$shipment->id}",
            ]);

            return $shipment->fresh(['carrier', 'origin', 'destination', 'items', 'trackingEvents']);
        });
    }

    /**
     * Transition status with validation, tracking event, and notifications.
     */
    public function transitionStatus(
        Shipment $shipment,
        string $newStatus,
        ?User $actor = null,
        ?string $description = null,
        ?array $locationData = null
    ): Shipment {
        $oldStatus = $shipment->current_status;

        if ($oldStatus === $newStatus) {
            return $shipment;
        }

        $this->assertCanTransition($shipment, $newStatus, $actor);

        return DB::transaction(function () use ($shipment, $oldStatus, $newStatus, $actor, $description, $locationData) {
            $oldValues = $shipment->toArray();

            $shipment->current_status = $newStatus;

            // Handle timestamps based on milestone status
            if ($newStatus === Shipment::STATUS_PICKED_UP || $newStatus === Shipment::STATUS_IN_TRANSIT) {
                if (! $shipment->actual_departure) {
                    $shipment->actual_departure = now();
                }
            }

            if ($newStatus === Shipment::STATUS_DELIVERED) {
                if (! $shipment->actual_arrival) {
                    $shipment->actual_arrival = now();
                }
            }

            $shipment->save();

            // Location information for tracking event
            $locationId = $locationData['location_id'] ?? null;
            $locationName = $locationData['location_name'] ?? null;
            $latitude = $locationData['latitude'] ?? null;
            $longitude = $locationData['longitude'] ?? null;

            if (! $locationName) {
                if ($newStatus === Shipment::STATUS_DELIVERED) {
                    $locationId = $shipment->destination_id;
                    $locationName = $shipment->destination?->name ?? 'Destination';
                    $latitude = $shipment->destination?->latitude;
                    $longitude = $shipment->destination?->longitude;
                } else {
                    $locationId = $shipment->origin_id;
                    $locationName = $shipment->origin?->name ?? 'Origin Facility';
                    $latitude = $shipment->origin?->latitude;
                    $longitude = $shipment->origin?->longitude;
                }
            }

            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status' => $newStatus,
                'event_time' => now(),
                'location_id' => $locationId,
                'location_name' => $locationName,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'description' => $description ?? "Status transitioned to {$newStatus}.",
                'is_exception' => false,
                'created_by' => $actor?->id,
            ]);

            // Audit
            $this->auditService->log(
                $actor,
                'STATUS_TRANSITION',
                Shipment::class,
                $shipment->id,
                ['current_status' => $oldStatus],
                ['current_status' => $newStatus]
            );

            // Notify customer
            Notification::create([
                'user_id' => $shipment->user_id,
                'title' => "Shipment Update: {$newStatus}",
                'message' => "Shipment #{$shipment->shipment_number} status changed to {$newStatus}.",
                'type' => 'STATUS_CHANGE',
                'link' => "/shipments/{$shipment->id}",
            ]);

            return $shipment->fresh(['carrier', 'origin', 'destination', 'trackingEvents', 'exceptions']);
        });
    }

    /**
     * Update shipment details.
     */
    public function updateShipment(Shipment $shipment, array $data, ?User $actor = null): Shipment
    {
        if (
            isset($data['current_status'])
            && $data['current_status'] !== $shipment->current_status
        ) {
            $this->assertCanTransition($shipment, $data['current_status'], $actor);
        }

        return DB::transaction(function () use ($shipment, $data, $actor) {
            $oldValues = $shipment->toArray();

            // If status is changing, route through transitionStatus validation
            if (isset($data['current_status']) && $data['current_status'] !== $shipment->current_status) {
                $newStatus = $data['current_status'];
                unset($data['current_status']);
                $this->transitionStatus($shipment, $newStatus, $actor);
            }

            $shipment->fill($data);

            // Re-evaluate ETA & delay if arrival dates changed
            if (isset($data['expected_arrival']) || isset($data['estimated_arrival'])) {
                $this->etaService->applyDelayEvaluation($shipment, false);
            }

            $shipment->save();

            $this->auditService->log(
                $actor,
                'UPDATE',
                Shipment::class,
                $shipment->id,
                $oldValues,
                $shipment->toArray()
            );

            return $shipment->fresh(['carrier', 'origin', 'destination']);
        });
    }

    /**
     * Delete shipment with cascade and audit log.
     */
    public function deleteShipment(Shipment $shipment, ?User $actor = null): bool
    {
        return DB::transaction(function () use ($shipment, $actor) {
            $shipmentId = $shipment->id;
            $shipmentNumber = $shipment->shipment_number;
            $oldData = $shipment->toArray();

            $this->auditService->log(
                $actor,
                'DELETE',
                Shipment::class,
                $shipmentId,
                $oldData,
                null
            );

            return $shipment->delete();
        });
    }

    /**
     * Helper to generate unique shipment tracking number (e.g. CT-2026-10482).
     */
    public function generateShipmentNumber(): string
    {
        do {
            $number = 'CT-'.date('Y').'-'.strtoupper(Str::random(5));
        } while (Shipment::where('shipment_number', $number)->exists());

        return $number;
    }

    public function assertCanTransition(Shipment $shipment, string $newStatus, ?User $actor = null): void
    {
        $oldStatus = $shipment->current_status;

        if ($this->canTransition($oldStatus, $newStatus)) {
            return;
        }

        $this->auditService->log(
            $actor,
            'STATUS_TRANSITION_REJECTED',
            Shipment::class,
            $shipment->id,
            ['current_status' => $oldStatus],
            ['attempted_status' => $newStatus]
        );

        throw new InvalidStatusTransitionException(
            $oldStatus,
            $newStatus,
            "Status transition from {$oldStatus} to {$newStatus} is prohibited by business rules. Terminal statuses like DELIVERED cannot be reverted."
        );
    }
}
