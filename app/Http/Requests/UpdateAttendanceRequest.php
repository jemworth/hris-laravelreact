<?php

namespace App\Http\Requests;

/**
 * Form request for updating an attendance record.
 */
class UpdateAttendanceRequest extends BaseFormRequest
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
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'time_in' => 'nullable|string|max:10',
            'time_out' => 'nullable|string|max:10',
            'total_hours' => 'nullable|numeric|min:0',
            'overtime_hours' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:50',
            'clock_method' => 'nullable|string|max:50',
            'remarks' => 'nullable|string|max:500',
        ];
    }
}
