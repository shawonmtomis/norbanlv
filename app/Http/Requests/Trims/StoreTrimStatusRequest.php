<?php

namespace App\Http\Requests\Trims;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrimStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:trim_statuses,name'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable'],
        ];
    }
}
