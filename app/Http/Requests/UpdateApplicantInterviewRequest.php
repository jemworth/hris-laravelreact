<?php

namespace App\Http\Requests;

/**
 * Form request for updating an applicant interview.
 */
class UpdateApplicantInterviewRequest extends BaseFormRequest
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
            'scheduled_at' => 'required|date',
            'interviewer_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:2000',
            'status' => 'required|string|in:scheduled,completed,cancelled,no_show',
        ];
    }
}
