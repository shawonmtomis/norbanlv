<?php

namespace App\Http\Requests\Fabrics;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSustainabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:sustainabilities,name,' . $this->sustainability->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
