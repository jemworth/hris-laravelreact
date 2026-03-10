<?php

namespace App\Http\Requests;

/**
 * Form request for updating a leave balance.
 */
class UpdateLeaveBalanceRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'entitled' => 'required|numeric|min:0',
            'used' => 'required|numeric|min:0',
            'balance' => 'required|numeric|min:0',
            'carried_over' => 'nullable|numeric|min:0',
        ];
    }
}
