<?php

namespace App\Http\Requests;

/**
 * Form request for updating a deduction type.
 */
class UpdateDeductionTypeRequest extends BaseFormRequest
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
            'type' => 'nullable|string|max:50',
            'amount' => 'nullable|numeric|min:0',
            'is_government' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_government' => $this->boolean('is_government', false),
            'is_active' => $this->boolean('is_active', true),
        ]);
    }
}
