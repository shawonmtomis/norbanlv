<?php

namespace App\Http\Requests\Fabrics;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDyeTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:dye_types,name,' . $this->dye_type->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
