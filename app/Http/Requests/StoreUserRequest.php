<?php

namespace App\Http\Requests;

/**
 * Form request for storing a user.
 */
class StoreUserRequest extends BaseFormRequest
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
            'username' => 'required|string|max:50|unique:users,username',
            'name' => 'required|string|max:150',
            'full_name' => 'nullable|string|max:150',
            'email' => 'nullable|email|max:255',
            'password' => 'required|string|min:6|confirmed',
            'status' => 'nullable|boolean',
            'roles' => 'nullable|array',
            'roles.*' => 'string|exists:roles,name',
            'employee_id' => 'nullable|exists:employees,id',
        ];
    }

    /**
     * Prepare data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => $this->boolean('status'),
        ]);
    }
}
