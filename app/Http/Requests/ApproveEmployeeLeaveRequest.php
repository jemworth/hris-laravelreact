<?php

namespace App\Http\Requests;

/**
 * Form request for approving an employee leave.
 */
class ApproveEmployeeLeaveRequest extends BaseFormRequest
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
            'approval_remarks' => 'nullable|string|max:500',
        ];
    }
}
