<?php

namespace App\Http\Requests;

/**
 * Form request for updating a payroll period.
 */
class UpdatePayrollPeriodRequest extends BaseFormRequest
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
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'pay_date' => 'required|date',
            'status' => 'nullable|string|in:draft,processing,processed,closed',
            'remarks' => 'nullable|string|max:1000',
        ];
    }
}
