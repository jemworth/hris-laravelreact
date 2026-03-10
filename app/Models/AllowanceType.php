<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Allowance type model.
 */
class AllowanceType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'type', 'amount', 'is_taxable', 'is_active'];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_taxable' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get employee allowances.
     */
    public function employeeAllowances()
    {
        return $this->hasMany(EmployeeAllowance::class);
    }
}
