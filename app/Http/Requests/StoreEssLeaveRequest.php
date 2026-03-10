<?php

namespace App\Http\Requests;

/**
 * Form request for storing an ESS leave request.
 */
class StoreEssLeaveRequest extends BaseFormRequest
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
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'days' => 'nullable|numeric|min:0',
            'reason' => 'nullable|string|max:1000',
        ];
    }
}
