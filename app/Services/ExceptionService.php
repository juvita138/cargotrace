<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExceptionService
{
    public function __construct(
        protected AuditService $auditService,
        protected EtaService $etaService
    ) {}

    /**
     * Raise a new shipment exception.
     */
    public function raiseException(Shipment $shipment, array $data, ?User $actor = null): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $detectedAt = isset($data['detected_at']) ? Carbon::parse($data['detected_at']) : now();

            $exception = ShipmentException::create([
                'shipment_id' => $shipment->id,
                'exception_type' => $data['exception_type'],
                'severity' => $data['severity'] ?? 'MEDIUM',
                'status' => ShipmentException::STATUS_OPEN,
                'title' => $data['title'],
                'description' => $data['description'],
                'detected_at' => $detectedAt,
            ]);

            // Add exception tracking event
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status' => 'EXCEPTION',
                'event_time' => $detectedAt,
                'location_id' => $data['location_id'] ?? null,
                'location_name' => $data['location_name'] ?? ($shipment->latestEvent?->location_name ?? 'In Transit Checkpoint'),
                'latitude' => $data['latitude'] ?? $shipment->latestEvent?->latitude,
                'longitude' => $data['longitude'] ?? $shipment->latestEvent?->longitude,
                'description' => "[EXCEPTION - {$exception->exception_type}] {$exception->title}: {$exception->description}",
                'is_exception' => true,
                'created_by' => $actor?->id,
            ]);

            // If an additional delay hours is estimated due to this exception, update estimated arrival
            if (!empty($data['additional_delay_hours'])) {
                $shipment->estimated_arrival = Carbon::parse($shipment->estimated_arrival)->addHours((int) $data['additional_delay_hours']);
                $shipment->delay_reason = "Exception raised: {$exception->title} ({$exception->exception_type})";
                $this->etaService->applyDelayEvaluation($shipment, true);
            }

            // Audit
            $this->auditService->log(
                $actor,
                'EXCEPTION_RAISED',
                ShipmentException::class,
                $exception->id,
                null,
                $exception->toArray()
            );

            // Notify Customer & Operators
            Notification::create([
                'user_id' => $shipment->user_id,
                'title' => "Shipment Exception Alert: {$exception->exception_type}",
                'message' => "Shipment #{$shipment->shipment_number} has encountered an issue: {$exception->title}",
                'type' => 'EXCEPTION_RAISED',
                'link' => "/shipments/{$shipment->id}",
            ]);

            return $exception;
        });
    }

    /**
     * Resolve an existing exception.
     */
    public function resolveException(
        ShipmentException $exception,
        array $resolutionData,
        ?User $actor = null
    ): ShipmentException {
        return DB::transaction(function () use ($exception, $resolutionData, $actor) {
            $oldValues = $exception->toArray();

            $exception->status = ShipmentException::STATUS_RESOLVED;
            $exception->resolved_at = now();
            $exception->resolved_by = $actor?->id;
            $exception->resolution_notes = $resolutionData['resolution_notes'] ?? 'Exception cleared and resolved by operator.';
            $exception->save();

            $shipment = $exception->shipment;

            // Add resolution tracking event
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status' => 'EXCEPTION_RESOLVED',
                'event_time' => now(),
                'location_name' => $shipment->latestEvent?->location_name ?? 'Transit Checkpoint',
                'latitude' => $shipment->latestEvent?->latitude,
                'longitude' => $shipment->latestEvent?->longitude,
                'description' => "[RESOLVED - {$exception->exception_type}] {$exception->title} has been resolved. Note: {$exception->resolution_notes}",
                'is_exception' => false,
                'created_by' => $actor?->id,
            ]);

            // Audit
            $this->auditService->log(
                $actor,
                'EXCEPTION_RESOLVED',
                ShipmentException::class,
                $exception->id,
                $oldValues,
                $exception->toArray()
            );

            // Notify Customer
            Notification::create([
                'user_id' => $shipment->user_id,
                'title' => "Exception Resolved ({$shipment->shipment_number})",
                'message' => "The issue ({$exception->title}) on shipment #{$shipment->shipment_number} has been resolved.",
                'type' => 'EXCEPTION_RESOLVED',
                'link' => "/shipments/{$shipment->id}",
            ]);

            return $exception;
        });
    }
}

