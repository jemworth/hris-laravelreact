<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Employee allowance assignment model.
 */
class EmployeeAllowance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'allowance_type_id', 'amount',
        'effective_from', 'effective_to', 'is_active',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the employee.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the allowance type.
     */
    public function allowanceType()
    {
        return $this->belongsTo(AllowanceType::class);
    }
}
