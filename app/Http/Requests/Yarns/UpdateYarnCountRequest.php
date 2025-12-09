<?php

namespace App\Http\Requests\Yarns;

use Illuminate\Foundation\Http\FormRequest;

class UpdateYarnCountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:yarn_counts,name,' . $this->yarn_count->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
