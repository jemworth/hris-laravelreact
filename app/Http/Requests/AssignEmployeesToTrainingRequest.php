<?php

namespace App\Http\Requests;

/**
 * Form request for assigning employees to a training.
 */
class AssignEmployeesToTrainingRequest extends BaseFormRequest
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
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'required|integer|exists:employees,id',
        ];
    }
}
