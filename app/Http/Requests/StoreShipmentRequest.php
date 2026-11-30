<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canManageShipments() ?? false;
    }

    public function rules(): array
    {
        return [
            'shipment_number' => 'nullable|string|max:50|unique:shipments,shipment_number',
            'reference_number' => 'nullable|string|max:100',
            'user_id' => 'required|exists:users,id',
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id|different:destination_id',
            'destination_id' => 'required|exists:locations,id',
            'cargo_type' => 'required|string|max:255',
            'weight_kg' => 'required|numeric|min:0.1',
            'volume_cbm' => 'required|numeric|min:0.01',
            'expected_departure' => 'required|date',
            'expected_arrival' => 'required|date|after_or_equal:expected_departure',
            'estimated_arrival' => 'nullable|date',
            'current_status' => 'nullable|in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED,CANCELLED',
            'notes' => 'nullable|string|max:1000',
            'items' => 'nullable|array',
            'items.*.description' => 'required_with:items|string|max:255',
            'items.*.quantity' => 'required_with:items|integer|min:1',
            'items.*.unit' => 'nullable|string|max:50',
            'items.*.weight_kg' => 'nullable|numeric|min:0',
            'items.*.dimensions' => 'nullable|string|max:100',
            'items.*.hs_code' => 'nullable|string|max:50',
        ];
    }
}

