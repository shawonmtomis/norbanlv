<?php

namespace App\Http\Requests\Accessories;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAccessoriesNameRequest extends FormRequest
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
        return [
                'accessories_item_id' => 'required|exists:accessories_items,id',
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('accessories_names', 'name')->ignore($this->route('accessories_name'))
                ],
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Accessories name is required.',
            'name.unique' => 'This accessories name already exists.',
            'name.max' => 'Accessories name must not exceed 255 characters.'
        ];
    }
}