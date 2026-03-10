<?php

namespace App\Http\Requests;

/**
 * Form request for updating an applicant.
 */
class UpdateApplicantRequest extends BaseFormRequest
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
            'job_posting_id' => 'nullable|exists:job_postings,id',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'resume_path' => 'nullable|string|max:500',
            'status' => 'nullable|string|in:new,screening,interviewed,offered,hired,rejected',
            'applied_at' => 'nullable|date',
            'notes' => 'nullable|string|max:2000',
        ];
    }
}
