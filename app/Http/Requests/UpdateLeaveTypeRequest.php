<?php

namespace App\Http\Requests;

/**
 * Form request for updating a leave type.
 */
class UpdateLeaveTypeRequest extends BaseFormRequest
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
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'default_days_per_year' => 'nullable|numeric|min:0',
            'is_paid' => 'boolean',
            'requires_approval' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $merge = [
            'is_paid' => $this->boolean('is_paid', true),
            'requires_approval' => $this->boolean('requires_approval', true),
            'is_active' => $this->boolean('is_active', true),
        ];
        $days = $this->input('default_days_per_year');
        if ($days === '' || $days === null) {
            $merge['default_days_per_year'] = 0;
        }
        $this->merge($merge);
    }
}
