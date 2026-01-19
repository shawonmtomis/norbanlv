<?php

namespace App\Http\Requests\DailyWork;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\DailyWork;

class UpdateDailyWorkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $dailyWork = $this->route('daily_work');
        
        return $this->user()->can('update', $dailyWork);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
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
        ];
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
        ];
    }
}