<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CarrierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $carrierId = $this->route('carrier')?->id ?? $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:carriers,code,' . $carrierId,
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'mode' => 'required|in:SEA,AIR,LAND,RAIL,MULTIMODAL',
            'is_active' => 'nullable|boolean',
        ];
    }
}

