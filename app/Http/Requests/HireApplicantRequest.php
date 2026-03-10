<?php

namespace App\Http\Requests;

/**
 * Form request for hiring an applicant.
 */
class HireApplicantRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'position_id' => 'required|exists:positions,id',
            'department_id' => 'nullable|exists:departments,id',
            'monthly_salary' => 'required|numeric|min:0',
            'date_hired' => 'required|date',
            'employment_type' => 'nullable|string|max:50',
        ];
    }
}
