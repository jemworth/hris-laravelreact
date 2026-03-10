<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Leave type model.
 */
class LeaveType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'description', 'default_days_per_year',
        'is_paid', 'requires_approval', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'requires_approval' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get employee leave requests.
     */
    public function employeeLeaves()
    {
        return $this->hasMany(EmployeeLeave::class);
    }

    /**
     * Get leave balances.
     */
    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }
}
