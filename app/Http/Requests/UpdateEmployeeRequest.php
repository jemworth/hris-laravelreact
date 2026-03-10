<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

/**
 * Form request for updating an employee.
 */
class UpdateEmployeeRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare data for validation (normalize checkbox).
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('create_login')) {
            $this->merge(['create_login' => 1]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $employeeId = $this->route('employee');
        $employeeKey = $employeeId instanceof \Illuminate\Database\Eloquent\Model
            ? $employeeId->getKey()
            : $employeeId;

        return [
            'employee_id' => ['required', 'string', 'max:50', Rule::unique('employees', 'employee_id')->ignore($employeeKey)],
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'suffix' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'mobile' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|string|in:Male,Female,Other',
            'civil_status' => 'nullable|string|max:50',
            'nationality' => 'nullable|string|max:100',
            'sss_number' => 'nullable|string|max:50',
            'philhealth_number' => 'nullable|string|max:50',
            'pagibig_number' => 'nullable|string|max:50',
            'tin' => 'nullable|string|max:50',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'shift_id' => 'nullable|exists:shifts,id',
            'employment_type' => 'nullable|string|max:50',
            'date_hired' => 'nullable|date',
            'date_regularized' => 'nullable|date',
            'date_separated' => 'nullable|date',
            'monthly_salary' => 'nullable|numeric|min:0',
            'daily_rate' => 'nullable|numeric|min:0',
            'working_days_per_month' => 'nullable|integer|min:1|max:31',
            'regular_start_time' => 'nullable|string|max:10',
            'regular_end_time' => 'nullable|string|max:10',
            'employment_status' => 'nullable|string|max:50',
            'pin' => 'nullable|string|max:50',
            'user_id' => 'nullable|exists:users,id',
            'emergency_contact' => 'nullable|string|max:500',
            'remarks' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'create_login' => 'nullable|boolean',
            'login_password' => 'required_if:create_login,1|nullable|string|min:6|confirmed',
        ];
    }
}
