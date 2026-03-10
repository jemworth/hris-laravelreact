<?php

namespace App\Http\Requests;

/**
 * Form request for updating a holiday.
 */
class UpdateHolidayRequest extends BaseFormRequest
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
            'date' => 'required|date',
            'type' => 'nullable|string|max:50',
            'rate' => 'nullable|numeric|min:0',
            'is_recurring' => 'boolean',
            'description' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_recurring' => $this->boolean('is_recurring', false),
        ]);
    }
}
