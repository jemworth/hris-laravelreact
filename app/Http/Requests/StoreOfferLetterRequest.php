<?php

namespace App\Http\Requests;

/**
 * Form request for storing an offer letter.
 */
class StoreOfferLetterRequest extends BaseFormRequest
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
            'position_id' => 'required|exists:positions,id',
            'salary' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'notes' => 'nullable|string|max:2000',
        ];
    }
}
