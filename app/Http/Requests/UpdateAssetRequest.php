<?php

namespace App\Http\Requests;

/**
 * Form request for updating an asset.
 */
class UpdateAssetRequest extends BaseFormRequest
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
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|integer|exists:asset_categories,id',
            'serial_number' => 'nullable|string|max:100',
            'assigned_employee_id' => 'nullable|integer|exists:employees,id',
            'purchase_date' => 'nullable|date',
            'status' => 'nullable|string|max:30|in:available,assigned,maintenance,retired',
        ];
    }
}
