<?php

namespace App\Http\Requests\Style;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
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
        $itemId = $this->route('item');
        if (is_object($itemId)) {
            $itemId = $itemId->id;
        }
        return [
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'name' => ['required', 'string', 'max:255', 'unique:items,name,' . ($itemId ?? 'NULL')],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
