<?php

namespace App\Http\Requests;

/**
 * Form request for updating a training.
 */
class UpdateTrainingRequest extends BaseFormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'provider' => 'nullable|string|max:150',
            'type' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:30|in:scheduled,in_progress,completed,cancelled',
        ];
    }
}
