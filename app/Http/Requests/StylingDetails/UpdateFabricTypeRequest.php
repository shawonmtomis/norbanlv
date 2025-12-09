<?php

namespace App\Http\Requests\StylingDetails;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFabricTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:255', Rule::unique('fabric_types','name')->ignore($this->fabric_type ?? $this->fabricType ?? $this->route('fabric_type'))],
            'description' => ['nullable','string'],
            'is_active' => ['sometimes','boolean'],
        ];
    }
}
