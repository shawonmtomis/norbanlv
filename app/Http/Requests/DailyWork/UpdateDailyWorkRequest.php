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
            'hours_worked' => [
                'required',
                'numeric',
                'min:0.5',
                'max:12',
            ],
            'work_description' => [
                'required',
                'string',
                'min:10',
                'max:1000',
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
            'hours_worked.required' => 'Hours worked is required.',
            'hours_worked.min' => 'Hours worked must be at least 0.5 hours.',
            'hours_worked.max' => 'Hours worked cannot exceed 12 hours per day.',
            'work_description.required' => 'Work description is required.',
            'work_description.min' => 'Work description must be at least 10 characters.',
            'work_description.max' => 'Work description cannot exceed 1000 characters.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $dailyWork = $this->route('daily_work');
            
            // Check if work can be updated (only pending works for Users)
            if (auth()->user()->role === 'User' && $dailyWork->status !== 'pending') {
                $validator->errors()->add('status', 'Only pending work entries can be updated.');
            }

            // Check if date is changing and if it conflicts with other entries
            $workDate = $this->input('work_date');
            if ($workDate !== $dailyWork->work_date) {
                $existingWork = \App\Models\DailyWork\DailyWork::where('user_id', $dailyWork->user_id)
                    ->where('work_date', $workDate)
                    ->where('id', '!=', $dailyWork->id)
                    ->exists();

                if ($existingWork) {
                    $validator->errors()->add('work_date', 'You already have a work entry for this date.');
                }
            }

            // Validate total hours for the day don't exceed 12
            $totalHours = \App\Models\DailyWork\DailyWork::where('user_id', $dailyWork->user_id)
                ->where('work_date', $workDate)
                ->where('id', '!=', $dailyWork->id)
                ->sum('hours_worked');

            $newHours = $this->input('hours_worked', 0);
            
            if (($totalHours + $newHours) > 12) {
                $validator->errors()->add('hours_worked', 'Total hours for this day cannot exceed 12 hours.');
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