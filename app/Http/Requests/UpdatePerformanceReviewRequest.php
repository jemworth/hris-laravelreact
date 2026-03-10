<?php

namespace App\Http\Requests;

/**
 * Form request for updating a performance review.
 */
class UpdatePerformanceReviewRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'required|exists:employees,id',
            'review_period' => 'nullable|string|max:50',
            'review_date' => 'required|date',
            'reviewer_id' => 'nullable|exists:users,id',
            'overall_rating' => 'nullable|numeric|min:0|max:5',
            'strengths' => 'nullable|string|max:2000',
            'improvements' => 'nullable|string|max:2000',
            'goals' => 'nullable|string|max:2000',
            'status' => 'nullable|string|in:Draft,Completed',
            'kpis' => 'nullable|array',
            'kpis.*.name' => 'required_with:kpis|string|max:255',
            'kpis.*.target' => 'nullable|numeric',
            'kpis.*.actual' => 'nullable|numeric',
            'kpis.*.score' => 'nullable|numeric|min:0|max:100',
        ];
    }
}
