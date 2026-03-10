<?php

namespace App\Http\Requests;

/**
 * Form request for storing an applicant interview.
 */
class StoreApplicantInterviewRequest extends BaseFormRequest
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
            'status' => 'nullable|string|in:scheduled,completed,cancelled,no_show',
        ];
    }
}
