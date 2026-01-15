<?php

namespace App\Http\Requests\DailyWork;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDailyWorkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by policies
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // For normal users, set user_id to their own ID
        // Super Admin and users with assign permission can select different users
        if (!$this->has('user_id') || (!auth()->user()->isSuperAdmin() && !auth()->user()->hasPermission('daily_work.assign_users'))) {
            $this->merge([
                'user_id' => auth()->id()
            ]);
        }

        // Map work_description to description for database compatibility
        if ($this->has('work_description')) {
            $this->merge([
                'description' => $this->input('work_description')
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'work_date' => [
                'required',
                'date',
                'before_or_equal:today',
                'after_or_equal:' . now()->subDays(7)->toDateString(), // Can't add work older than 7 days
            ],
            'order_id' => [
                'required',
                'integer',
                'exists:order_master,id',
            ],
            'task_id' => [
                'nullable',
                'integer',
                'exists:tasks,id',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $task = \App\Models\DailyWork\Task::find($value);
                        if ($task && !$task->allowsNewWork()) {
                            $fail('Selected task does not allow new work entries.');
                        }
                    }
                },
            ],
            'work_description' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
            'description' => [
                'sometimes',
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
            'user_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:users,id',
            ],
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'work_date.required' => 'Work date is required.',
            'work_date.before_or_equal' => 'Work date cannot be in the future.',
            'work_date.after_or_equal' => 'Work date cannot be more than 7 days old.',
            'order_id.required' => 'Order selection is required.',
            'order_id.exists' => 'Selected order does not exist.',
            'task_id.exists' => 'Selected task does not exist.',
            'work_description.required' => 'Work description is required.',
            'work_description.min' => 'Work description must be at least 10 characters.',
            'work_description.max' => 'Work description cannot exceed 1000 characters.',
            'description.required' => 'Work description is required.',
            'description.min' => 'Work description must be at least 10 characters.',
            'description.max' => 'Work description cannot exceed 1000 characters.',
            'user_id.required' => 'User selection is required.',
            'user_id.exists' => 'Selected user does not exist.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Check if user already has work entry for this order and date
            $userId = $this->input('user_id') ?: auth()->id();
            $workDate = $this->input('work_date');
            $orderId = $this->input('order_id');
            
            $existingWork = \App\Models\DailyWork\DailyWork::where('user_id', $userId)
                ->where('work_date', $workDate)
                ->where('order_id', $orderId)
                ->exists();

            if ($existingWork) {
                $validator->errors()->add('order_id', 'You already have a work entry for this order on this date.');
            }

            // Note: Hours validation removed as hours_worked field is no longer used

            // Validate order and task relationship
            $taskId = $this->input('task_id');
            
            if ($orderId && $taskId) {
                $task = \App\Models\DailyWork\Task::find($taskId);
                if ($task && $task->order_id !== (int)$orderId) {
                    $validator->errors()->add('task_id', 'Selected task does not belong to the selected order.');
                }
            }
        });
    }
}