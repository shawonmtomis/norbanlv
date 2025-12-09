<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
        $userId = $this->route('user')->id;

        return [
            'emp_id' => ['required', 'string', 'max:50', Rule::unique('users', 'emp_id')->ignore($userId)],
            'full_name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'factory_id' => ['nullable', 'exists:system_factories,id'],
            'location_id' => ['nullable', 'exists:system_locations,id'],
            'department_id' => ['nullable', 'exists:system_departments,id'],
            'designation_id' => ['nullable', 'exists:system_designations,id'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'emp_id' => 'employee ID',
            'full_name' => 'full name',
            'factory_id' => 'factory',
            'location_id' => 'location',
            'department_id' => 'department',
            'designation_id' => 'designation',
        ];
    }
}
