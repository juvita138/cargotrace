<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;

class EtaService
{
    /**
     * Evaluate delay for a shipment based on expected and estimated arrival.
     *
     * Rules according to PPT Slide 08:
     * - If estimated_arrival > expected_arrival, shipment is DELAYED.
     * - Delay hours = (estimated_arrival - expected_arrival) in hours.
     * - Severity levels:
     *     0 < delay <= 6h  => LOW
     *     6h < delay <= 24h => MEDIUM
     *     delay > 24h       => HIGH
     * - If estimated_arrival <= expected_arrival, shipment is ON_TIME (severity NONE, 0 delay hours).
     */
    public function evaluateDelay(Shipment $shipment, ?int $customThresholdHours = null): array
    {
        $expected = Carbon::parse($shipment->expected_arrival);
        $estimated = Carbon::parse($shipment->estimated_arrival);

        if ($estimated->gt($expected)) {
            // Calculate delay in full hours (round up to nearest integer hour)
            $diffSeconds = abs($estimated->diffInSeconds($expected));
            $delayHours = (int) ceil($diffSeconds / 3600);

            // Determine severity
            if ($customThresholdHours !== null) {
                // If custom group threshold is applied (e.g., 12h, 18h, 24h)
                $severity = $delayHours > $customThresholdHours ? 'HIGH' : ($delayHours > 6 ? 'MEDIUM' : 'LOW');
            } else {
                if ($delayHours <= 6) {
                    $severity = 'LOW';
                } elseif ($delayHours <= 24) {
                    $severity = 'MEDIUM';
                } else {
                    $severity = 'HIGH';
                }
            }

            return [
                'delay_status' => Shipment::DELAY_DELAYED,
                'delay_hours' => $delayHours,
                'delay_severity' => $severity,
                'delay_reason' => $shipment->delay_reason ?? "Estimated arrival exceeds expected delivery by {$delayHours} hour(s).",
            ];
        }

        return [
            'delay_status' => Shipment::DELAY_ON_TIME,
            'delay_hours' => 0,
            'delay_severity' => 'NONE',
            'delay_reason' => null,
        ];
    }

    /**
     * Apply delay evaluation results to a shipment model.
     */
    public function applyDelayEvaluation(Shipment $shipment, bool $save = true, ?int $customThresholdHours = null): Shipment
    {
        $result = $this->evaluateDelay($shipment, $customThresholdHours);

        $shipment->delay_status = $result['delay_status'];
        $shipment->delay_hours = $result['delay_hours'];
        $shipment->delay_severity = $result['delay_severity'];
        $shipment->delay_reason = $result['delay_reason'];

        if ($save) {
            $shipment->save();
        }

        return $shipment;
    }
}
