<?php

namespace App\Repositories;

use App\Models\Payroll;
use App\Models\PayrollPeriod;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for Payroll data access.
 */
class PayrollRepository
{
    /**
     * Get payroll records for a period.
     *
     * @return Collection<int, Payroll>
     */
    public function getByPeriod(PayrollPeriod $payrollPeriod): Collection
    {
        return Payroll::with('employee')
            ->where('payroll_period_id', $payrollPeriod->id)
            ->orderBy('employee_id')
            ->get();
    }

    /**
     * Find payroll by ID.
     */
    public function find(int $id): ?Payroll
    {
        return Payroll::with(['employee', 'payrollPeriod', 'items'])->find($id);
    }

    /**
     * Create a new payroll record.
     */
    public function create(array $data): Payroll
    {
        return Payroll::create($data);
    }

    /**
     * Check if payroll exists for employee in period.
     */
    public function existsForEmployeeInPeriod(int $payrollPeriodId, int $employeeId): bool
    {
        return Payroll::where('payroll_period_id', $payrollPeriodId)
            ->where('employee_id', $employeeId)
            ->exists();
    }
}
