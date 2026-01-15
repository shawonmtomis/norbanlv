<?php

namespace App\Http\Requests\DailyWork;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDailyWorkRequest extends FormRequest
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
        // Super Admin and authorized users can update different users
        if (!$this->has('user_id') || (!auth()->user()->isSuperAdmin() && !auth()->user()->hasPermission('daily_work.assign_users'))) {
            $this->merge([
                'user_id' => auth()->id()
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
                'after_or_equal:' . now()->subDays(7)->toDateString(),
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
            $dailyWork = $this->route('daily_work');
            
            if (!$dailyWork) {
                return; // No daily work found, let it fail naturally
            }
            
            // Check if work can be updated (only pending works for Users)
            if (auth()->user()->role === 'User' && $dailyWork->status !== 'pending') {
                $validator->errors()->add('status', 'Only pending work entries can be updated.');
            }

            // Check if date is changing and if it conflicts with other entries
            $workDate = $this->input('work_date');
            if ($workDate && $dailyWork->work_date && $workDate !== $dailyWork->work_date->format('Y-m-d')) {
                $existingWork = \App\Models\DailyWork\DailyWork::where('user_id', $dailyWork->user_id)
                    ->where('work_date', $workDate)
                    ->where('id', '!=', $dailyWork->id)
                    ->exists();

                if ($existingWork) {
                    $validator->errors()->add('work_date', 'You already have a work entry for this date.');
                }
            }

            // Validate order and task relationship
            $orderId = $this->input('order_id');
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