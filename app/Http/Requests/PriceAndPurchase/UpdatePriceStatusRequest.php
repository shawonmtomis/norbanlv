<?php

namespace App\Http\Requests\PriceAndPurchase;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePriceStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:price_statuses,name,' . $this->price_status->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
