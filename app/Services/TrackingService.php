<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TrackingService
{
    public function __construct(
        protected AuditService $auditService,
        protected EtaService $etaService,
        protected ShipmentService $shipmentService
    ) {}

    /**
     * Add a historical tracking event to a shipment.
     */
    public function addTrackingEvent(Shipment $shipment, array $data, ?User $actor = null): TrackingEvent
    {
        // Validate event time
        $eventTime = isset($data['event_time']) ? Carbon::parse($data['event_time']) : now();
        $eventStatus = strtoupper($data['status'] ?? '');
        $updatesLifecycle = in_array($eventStatus, [
            Shipment::STATUS_BOOKED,
            Shipment::STATUS_PICKED_UP,
            Shipment::STATUS_IN_TRANSIT,
            Shipment::STATUS_DELIVERED,
        ], true);

        if ($updatesLifecycle) {
            $this->shipmentService->assertCanTransition($shipment, $eventStatus, $actor);
        }

        return DB::transaction(function () use ($shipment, $data, $eventTime, $actor, $eventStatus, $updatesLifecycle) {
            $event = TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status' => $data['status'] ?? $shipment->current_status,
                'event_time' => $eventTime,
                'location_id' => $data['location_id'] ?? null,
                'location_name' => $data['location_name'],
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'description' => $data['description'],
                'is_exception' => (bool) ($data['is_exception'] ?? false),
                'created_by' => $actor?->id,
            ]);

            // Update shipment's current status if matching valid milestone and not terminal
            if ($updatesLifecycle) {
                if ($shipment->current_status !== Shipment::STATUS_DELIVERED && $shipment->current_status !== Shipment::STATUS_CANCELLED) {
                    $shipment->current_status = $eventStatus;

                    if ($eventStatus === Shipment::STATUS_DELIVERED && ! $shipment->actual_arrival) {
                        $shipment->actual_arrival = $eventTime;
                    }

                    if (($eventStatus === Shipment::STATUS_PICKED_UP || $eventStatus === Shipment::STATUS_IN_TRANSIT) && ! $shipment->actual_departure) {
                        $shipment->actual_departure = $eventTime;
                    }

                    $shipment->save();
                }
            }

            // If new estimated arrival provided with event, update and re-evaluate delay
            if (! empty($data['new_estimated_arrival'])) {
                $shipment->estimated_arrival = Carbon::parse($data['new_estimated_arrival']);
                $this->etaService->applyDelayEvaluation($shipment, true);
            }

            // Audit
            $this->auditService->log(
                $actor,
                'TRACKING_ADDED',
                Shipment::class,
                $shipment->id,
                null,
                $event->toArray()
            );

            // Notify customer
            Notification::create([
                'user_id' => $shipment->user_id,
                'title' => "Tracking Update: {$event->status}",
                'message' => "Shipment #{$shipment->shipment_number} at {$event->location_name}: {$event->description}",
                'type' => $event->is_exception ? 'DELAY_ALERT' : 'STATUS_CHANGE',
                'link' => "/shipments/{$shipment->id}",
            ]);

            return $event;
        });
    }
}
