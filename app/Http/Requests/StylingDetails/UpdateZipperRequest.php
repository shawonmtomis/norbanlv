<?php

namespace App\Http\Requests\StylingDetails;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateZipperRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:255', Rule::unique('zippers','name')->ignore($this->zipper)],
            'description' => ['nullable','string'],
            'is_active' => ['sometimes','boolean'],
        ];
    }
}
