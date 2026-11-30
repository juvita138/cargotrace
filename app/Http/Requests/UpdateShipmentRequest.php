<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canManageShipments() ?? false;
    }

    public function rules(): array
    {
        return [
            'reference_number' => 'nullable|string|max:100',
            'carrier_id' => 'sometimes|exists:carriers,id',
            'origin_id' => 'sometimes|exists:locations,id',
            'destination_id' => 'sometimes|exists:locations,id',
            'cargo_type' => 'sometimes|string|max:255',
            'weight_kg' => 'sometimes|numeric|min:0.1',
            'volume_cbm' => 'sometimes|numeric|min:0.01',
            'expected_departure' => 'sometimes|date',
            'expected_arrival' => 'sometimes|date',
            'estimated_arrival' => 'sometimes|date',
            'current_status' => 'sometimes|in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED,CANCELLED',
            'delay_reason' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ];
    }
}

