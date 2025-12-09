<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('location')?->id ?? null;
        
        return [
            'factory_id' => 'required|exists:system_factories,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:system_locations,code,' . $id,
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
