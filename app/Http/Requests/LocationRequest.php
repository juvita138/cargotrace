<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $locationId = $this->route('location')?->id ?? $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:locations,code,' . $locationId,
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'type' => 'required|in:PORT,AIRPORT,WAREHOUSE,INLAND_HUB',
        ];
    }
}

