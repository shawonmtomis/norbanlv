<?php

namespace App\Http\Requests\SampleStatus;

use Illuminate\Foundation\Http\FormRequest;

class StoreBlackSsFitStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:black_ss_fit_statuses,name'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
