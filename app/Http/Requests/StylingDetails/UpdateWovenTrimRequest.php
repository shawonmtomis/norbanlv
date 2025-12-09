<?php

namespace App\Http\Requests\StylingDetails;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWovenTrimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:255', Rule::unique('woven_trims','name')->ignore($this->woven_trim ?? $this->wovenTrim ?? $this->route('woven_trim'))],
            'description' => ['nullable','string'],
            'is_active' => ['sometimes','boolean'],
        ];
    }
}
