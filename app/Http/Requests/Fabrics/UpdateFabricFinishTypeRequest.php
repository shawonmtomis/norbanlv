<?php

namespace App\Http\Requests\Fabrics;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFabricFinishTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:fabric_finish_types,name,' . $this->fabric_finish_type->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
