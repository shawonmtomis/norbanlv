<?php

namespace App\Http\Requests\Style;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $orderTypeId = $this->route('order_type');
        if (is_object($orderTypeId)) {
            $orderTypeId = $orderTypeId->id;
        }
        return [
            'name' => ['required', 'string', 'max:255', 'unique:order_types,name,' . ($orderTypeId ?? 'NULL')],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
