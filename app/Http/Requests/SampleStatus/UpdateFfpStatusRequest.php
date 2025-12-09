<?php

namespace App\Http\Requests\SampleStatus;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFfpStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:ffp_statuses,name,' . $this->ffp_status->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
