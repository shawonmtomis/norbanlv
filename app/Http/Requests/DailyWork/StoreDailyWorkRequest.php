<?php

namespace App\Http\Requests\DailyWork;

use Illuminate\Foundation\Http\FormRequest;

class StoreDailyWorkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Check if user can create daily work
        if ($this->filled('user_id') && $this->user_id != auth()->id()) {
            return $this->user()->can('createForOthers', \App\Models\DailyWork::class);
        }

        return $this->user()->can('create', \App\Models\DailyWork::class);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'order_id' => [
                'required',
                'integer',
                'exists:order_master,id',
            ],
            'work_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'description' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
        ];

        return $rules;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Always ensure user_id is set
        if (!$this->filled('user_id')) {
            $this->merge([
                'user_id' => auth()->id(),
            ]);
        } else {
            // If user_id is provided, check if user has permission to create for others
            if ($this->user_id != auth()->id() && !$this->user()->can('createForOthers', \App\Models\DailyWork::class)) {
                // If no permission, override with current user's ID
                $this->merge([
                    'user_id' => auth()->id(),
                ]);
            }
        }
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'order_id.required' => 'Please select an order.',
            'order_id.exists' => 'The selected order does not exist.',
            'work_date.required' => 'Work date is required.',
            'work_date.before_or_equal' => 'Work date cannot be in the future.',
            'description.required' => 'Work description is required.',
            'description.min' => 'Work description must be at least 10 characters.',
            'description.max' => 'Work description cannot exceed 1000 characters.',
            'user_id.required' => 'Please select a user.',
            'user_id.exists' => 'The selected user does not exist.',
            'start_time.required' => 'Start time is required.',
            'start_time.date_format' => 'Start time must be in HH:MM format.',
        ];
    }
}