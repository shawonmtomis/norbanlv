<?php

namespace App\Http\Requests\PriceAndPurchase;

use Illuminate\Foundation\Http\FormRequest;

class StorePriceStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:price_statuses,name',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }
}
