<?php

namespace App\Http\Requests;

/**
 * Form request for updating ESS profile (employee self-update).
 */
class UpdateEssProfileRequest extends BaseFormRequest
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
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'mobile' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'emergency_contact' => 'nullable|string|max:500',
        ];
    }
}
