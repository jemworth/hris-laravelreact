<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Payroll model (individual employee payroll per period).
 */
class Payroll extends Model
{
    use HasFactory;

    protected $table = 'payroll';

    protected $fillable = [
        'payroll_period_id', 'employee_id', 'gross_salary', 'total_allowances', 'total_deductions',
        'net_salary', 'sss', 'philhealth', 'pagibig', 'tax', 'status', 'remarks',
    ];

    protected $casts = [
        'gross_salary' => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'sss' => 'decimal:2',
        'philhealth' => 'decimal:2',
        'pagibig' => 'decimal:2',
        'tax' => 'decimal:2',
    ];

    /**
     * Get the payroll period.
     */
    public function payrollPeriod()
    {
        return $this->belongsTo(PayrollPeriod::class);
    }

    /**
     * Get the employee.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get payroll items (earnings/deductions breakdown).
     */
    public function items()
    {
        return $this->hasMany(PayrollItem::class);
    }
}
