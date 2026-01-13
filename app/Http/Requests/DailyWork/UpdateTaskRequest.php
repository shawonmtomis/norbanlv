<?php

namespace App\Http\Requests\DailyWork;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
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
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'order_id' => [
                'required',
                'integer',
                'exists:order_master,id',
            ],
            'assigned_to' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],
            'status' => [
                'required',
                Rule::in(['pending', 'in_progress', 'completed']),
            ],
            'priority' => [
                'nullable',
                Rule::in(['low', 'medium', 'high', 'urgent']),
            ],
            'estimated_hours' => [
                'nullable',
                'numeric',
                'min:0.5',
                'max:1000',
            ],
            'due_date' => [
                'nullable',
                'date',
                'after:today',
            ],
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Task name is required.',
            'name.min' => 'Task name must be at least 3 characters.',
            'name.max' => 'Task name cannot exceed 255 characters.',
            'description.max' => 'Task description cannot exceed 1000 characters.',
            'order_id.required' => 'Order selection is required.',
            'order_id.exists' => 'Selected order does not exist.',
            'assigned_to.exists' => 'Selected user does not exist.',
            'status.required' => 'Task status is required.',
            'status.in' => 'Invalid task status selected.',
            'priority.in' => 'Invalid priority level selected.',
            'estimated_hours.min' => 'Estimated hours must be at least 0.5.',
            'estimated_hours.max' => 'Estimated hours cannot exceed 1000.',
            'due_date.after' => 'Due date must be in the future.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $task = $this->route('task');
            
            // Check for duplicate task names within the same order (excluding current task)
            $name = $this->input('name');
            $orderId = $this->input('order_id');
            
            if ($name && $orderId) {
                $existingTask = \App\Models\DailyWork\Task::where('order_id', $orderId)
                    ->where('name', $name)
                    ->where('id', '!=', $task->id)
                    ->exists();

                if ($existingTask) {
                    $validator->errors()->add('name', 'A task with this name already exists for this order.');
                }
            }

            // Validate assigned user has appropriate permissions
            $assignedTo = $this->input('assigned_to');
            if ($assignedTo) {
                $user = \App\Models\User::find($assignedTo);
                if ($user && $user->role === 'Admin') {
                    $validator->errors()->add('assigned_to', 'Tasks cannot be assigned to Admin users.');
                }
            }

            // Validate status transitions for Users
            if (auth()->user()->role === 'User') {
                $currentStatus = $task->status;
                $newStatus = $this->input('status');
                
                // Users can only move tasks from 'pending' to 'in_progress' or 'in_progress' to 'completed'
                $allowedTransitions = [
                    'pending' => ['in_progress'],
                    'in_progress' => ['completed'],
                    'completed' => [], // Cannot change from completed
                ];
                
                if (isset($allowedTransitions[$currentStatus]) && 
                    !in_array($newStatus, array_merge([$currentStatus], $allowedTransitions[$currentStatus]))) {
                    $validator->errors()->add('status', 'Invalid status transition.');
                }
            }

            // Cannot mark as completed if assigned to someone else (for Users)
            if (auth()->user()->role === 'User' && 
                $this->input('status') === 'completed' && 
                $task->assigned_to !== auth()->id()) {
                $validator->errors()->add('status', 'You can only complete tasks assigned to you.');
            }
        });
    }
}