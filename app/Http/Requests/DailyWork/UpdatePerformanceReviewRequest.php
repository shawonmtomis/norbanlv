<?php

namespace App\Http\Requests\DailyWork;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePerformanceReviewRequest extends FormRequest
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
            'review_type' => [
                'required',
                Rule::in(['daily', 'weekly', 'monthly']),
            ],
            'review_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'period_from' => [
                'required',
                'date',
                'before_or_equal:period_to',
            ],
            'period_to' => [
                'required',
                'date',
                'after_or_equal:period_from',
                'before_or_equal:today',
            ],
            'performance_score' => [
                'required',
                'numeric',
                'min:1',
                'max:10',
            ],
            'comments' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'recommendations' => [
                'nullable',
                'string',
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
            'review_type.required' => 'Review type is required.',
            'review_type.in' => 'Invalid review type selected.',
            'review_date.required' => 'Review date is required.',
            'review_date.before_or_equal' => 'Review date cannot be in the future.',
            'period_from.required' => 'Review period start date is required.',
            'period_from.before_or_equal' => 'Period start date must be before or equal to end date.',
            'period_to.required' => 'Review period end date is required.',
            'period_to.after_or_equal' => 'Period end date must be after or equal to start date.',
            'period_to.before_or_equal' => 'Period end date cannot be in the future.',
            'performance_score.required' => 'Performance score is required.',
            'performance_score.min' => 'Performance score must be at least 1.',
            'performance_score.max' => 'Performance score cannot exceed 10.',
            'comments.max' => 'Comments cannot exceed 2000 characters.',
            'recommendations.max' => 'Recommendations cannot exceed 1000 characters.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $performanceReview = $this->route('performance_review');
            $reviewType = $this->input('review_type');
            $periodFrom = $this->input('period_from');
            $periodTo = $this->input('period_to');

            // Check for overlapping reviews for the same user and period (excluding current review)
            if ($periodFrom && $periodTo) {
                $overlappingReview = \App\Models\DailyWork\PerformanceReview::where('user_id', $performanceReview->user_id)
                    ->where('review_type', $reviewType)
                    ->where('id', '!=', $performanceReview->id)
                    ->where(function ($query) use ($periodFrom, $periodTo) {
                        $query->whereBetween('period_from', [$periodFrom, $periodTo])
                            ->orWhereBetween('period_to', [$periodFrom, $periodTo])
                            ->orWhere(function ($q) use ($periodFrom, $periodTo) {
                                $q->where('period_from', '<=', $periodFrom)
                                  ->where('period_to', '>=', $periodTo);
                            });
                    })
                    ->exists();

                if ($overlappingReview) {
                    $validator->errors()->add('period_from', 'A review already exists for this user and period.');
                }
            }

            // Validate period duration based on review type
            if ($periodFrom && $periodTo && $reviewType) {
                $startDate = \Carbon\Carbon::parse($periodFrom);
                $endDate = \Carbon\Carbon::parse($periodTo);
                $daysDiff = $startDate->diffInDays($endDate);

                switch ($reviewType) {
                    case 'daily':
                        if ($daysDiff > 1) {
                            $validator->errors()->add('period_to', 'Daily review period cannot exceed 1 day.');
                        }
                        break;
                    case 'weekly':
                        if ($daysDiff > 7) {
                            $validator->errors()->add('period_to', 'Weekly review period cannot exceed 7 days.');
                        }
                        break;
                    case 'monthly':
                        if ($daysDiff > 31) {
                            $validator->errors()->add('period_to', 'Monthly review period cannot exceed 31 days.');
                        }
                        break;
                }
            }

            // Only the original reviewer or Admin can update
            if (auth()->user()->role !== 'Admin' && 
                auth()->id() !== $performanceReview->reviewer_id) {
                $validator->errors()->add('reviewer', 'Only the original reviewer or Admin can update this review.');
            }
        });
    }
}