<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Leave balance model (per employee, per leave type, per year).
 */
class LeaveBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'leave_type_id', 'year',
        'entitled', 'used', 'balance', 'carried_over',
    ];

    protected $casts = [
        'entitled' => 'decimal:2',
        'used' => 'decimal:2',
        'balance' => 'decimal:2',
        'carried_over' => 'decimal:2',
    ];

    /**
     * Get the employee.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the leave type.
     */
    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }
}
