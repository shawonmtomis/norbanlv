<?php

namespace App\Http\Requests\SampleStatus;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBaseHangerStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:base_hanger_statuses,name,' . $this->base_hanger_status->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
