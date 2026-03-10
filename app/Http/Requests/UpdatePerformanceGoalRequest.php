<?php

namespace App\Http\Requests;

/**
 * Form request for updating a performance goal.
 */
class UpdatePerformanceGoalRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'required|exists:employees,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'target_date' => 'nullable|date',
            'status' => 'nullable|string|in:Pending,In Progress,Completed,Cancelled',
            'weight' => 'nullable|numeric|min:0|max:100',
        ];
    }
}
