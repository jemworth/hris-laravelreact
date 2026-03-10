<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

/**
 * Form request for updating a role.
 */
class UpdateRoleRequest extends BaseFormRequest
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
        $role = $this->route('role');

        return [
            'name' => ['required', 'string', 'max:125', 'alpha_dash', Rule::unique('roles', 'name')->where('guard_name', 'web')->ignore($role)],
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ];
    }
}
