<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Deduction type model.
 */
class DeductionType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'type', 'amount', 'is_government', 'is_active'];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_government' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get employee deductions.
     */
    public function employeeDeductions()
    {
        return $this->hasMany(EmployeeDeduction::class);
    }
}
