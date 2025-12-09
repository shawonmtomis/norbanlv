<?php

namespace App\Http\Requests\SampleStatus;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFirstProtoStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:first_proto_statuses,name,' . $this->first_proto_status->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
