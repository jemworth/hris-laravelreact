<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Employee deduction assignment model.
 */
class EmployeeDeduction extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'deduction_type_id', 'amount', 'balance',
        'effective_from', 'effective_to', 'is_active',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance' => 'decimal:2',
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
     * Get the deduction type.
     */
    public function deductionType()
    {
        return $this->belongsTo(DeductionType::class);
    }
}
