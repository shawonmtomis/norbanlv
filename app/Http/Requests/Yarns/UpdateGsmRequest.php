<?php

namespace App\Http\Requests\Yarns;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGsmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:gsms,name,' . $this->gsm->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
