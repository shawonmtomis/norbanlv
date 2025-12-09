<?php

namespace App\Http\Requests\Accessories;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccessoriesUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:accessories_units,name'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}