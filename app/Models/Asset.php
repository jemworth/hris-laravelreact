<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Asset model.
 */
class Asset extends Model
{
    protected $fillable = [
        'name', 'category_id', 'serial_number', 'assigned_employee_id',
        'purchase_date', 'status',
    ];

    protected $casts = [
        'purchase_date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(AssetCategory::class, 'category_id');
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(Employee::class, 'assigned_employee_id');
    }
}
