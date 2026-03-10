<?php

namespace App\Http\Requests;

/**
 * Form request for updating a job posting.
 */
class UpdateJobPostingRequest extends BaseFormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'description' => 'nullable|string|max:5000',
            'requirements' => 'nullable|string|max:5000',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'employment_type' => 'nullable|string|max:50',
            'posted_at' => 'nullable|date',
            'closing_date' => 'nullable|date',
            'status' => 'nullable|string|in:open,closed,filled',
            'openings' => 'nullable|integer|min:1',
        ];
    }
}
