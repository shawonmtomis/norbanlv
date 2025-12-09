<?php

namespace App\Http\Requests\StylingDetails;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmbellishmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:255','unique:embellishments,name'],
            'description' => ['nullable','string'],
            'is_active' => ['sometimes','boolean'],
        ];
    }
}
