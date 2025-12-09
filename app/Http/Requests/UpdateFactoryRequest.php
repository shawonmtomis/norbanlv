<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFactoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('factory')?->id ?? null;

        return [
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:system_factories,code,' . $id,
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
