<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDesignationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'department_id' => 'required|exists:system_departments,id',
            'name' => 'required|string|max:255',
            'level' => 'nullable|string|max:50',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
