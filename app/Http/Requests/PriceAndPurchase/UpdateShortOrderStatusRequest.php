<?php

namespace App\Http\Requests\PriceAndPurchase;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShortOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:short_order_statuses,name,' . $this->short_order_status->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
