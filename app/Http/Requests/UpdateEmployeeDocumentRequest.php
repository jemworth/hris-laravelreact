<?php

namespace App\Http\Requests;

/**
 * Form request for updating an employee document.
 */
class UpdateEmployeeDocumentRequest extends BaseFormRequest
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
            'type' => 'required|string|in:Contract,ID,Certification,Training,Other',
            'name' => 'required|string|max:150',
            'file' => 'nullable|file|max:10240', // 10MB
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:issue_date',
            'description' => 'nullable|string|max:1000',
        ];
    }
}
