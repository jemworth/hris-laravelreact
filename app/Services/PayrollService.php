<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollPeriod;
use App\Repositories\AttendanceRepository;
use App\Repositories\EmployeeRepository;
use App\Repositories\PayrollRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Service for Payroll business logic.
 */
class PayrollService
{
    /** @var PayrollRepository */
    protected $payrollRepository;

    /** @var EmployeeRepository */
    protected $employeeRepository;

    /** @var AttendanceRepository */
    protected $attendanceRepository;

    /** @var AccountingService */
    protected $accountingService;

    public function __construct(
        PayrollRepository $payrollRepository,
        EmployeeRepository $employeeRepository,
        AttendanceRepository $attendanceRepository,
        AccountingService $accountingService
    ) {
        $this->payrollRepository = $payrollRepository;
        $this->employeeRepository = $employeeRepository;
        $this->attendanceRepository = $attendanceRepository;
        $this->accountingService = $accountingService;
    }

    /**
     * Get payroll records for a period.
     *
     * @return Collection<int, Payroll>
     */
    public function getByPeriod(PayrollPeriod $payrollPeriod): Collection
    {
        return $this->payrollRepository->getByPeriod($payrollPeriod);
    }

    /**
     * Find payroll by ID.
     */
    public function find(int $id): ?Payroll
    {
        return $this->payrollRepository->find($id);
    }

    /**
     * Generate payroll for a period (creates payroll records for active employees).
     */
    public function generate(PayrollPeriod $payrollPeriod): int
    {
        $employees = Employee::whereIn('employment_status', ['active', 'Active'])
            ->whereNotNull('monthly_salary')
            ->get();

        $created = 0;

        DB::transaction(function () use ($payrollPeriod, $employees, &$created) {
            foreach ($employees as $employee) {
                if ($this->payrollRepository->existsForEmployeeInPeriod($payrollPeriod->id, $employee->id)) {
                    continue;
                }

                $grossSalary = (float) ($employee->monthly_salary ?? 0);
                $sss = 0;
                $philhealth = 0;
                $pagibig = 0;
                $tax = 0;
                $totalAllowances = 0;
                $totalDeductions = 0;

                $overtimeHours = $this->attendanceRepository->getTotalOvertimeHours(
                    $employee->id,
                    $payrollPeriod->period_start->format('Y-m-d'),
                    $payrollPeriod->period_end->format('Y-m-d')
                );
                $dailyRate = (float) ($employee->daily_rate ?? ($employee->monthly_salary / ($employee->working_days_per_month ?: 22)));
                $overtimePay = $overtimeHours * ($dailyRate / 8 * 1.25);
                $totalAllowances += $overtimePay;

                $this->payrollRepository->create([
                    'payroll_period_id' => $payrollPeriod->id,
                    'employee_id' => $employee->id,
                    'gross_salary' => $grossSalary,
                    'total_allowances' => $totalAllowances,
                    'total_deductions' => $totalDeductions + $sss + $philhealth + $pagibig + $tax,
                    'net_salary' => $grossSalary + $totalAllowances - $totalDeductions - $sss - $philhealth - $pagibig - $tax,
                    'sss' => $sss,
                    'philhealth' => $philhealth,
                    'pagibig' => $pagibig,
                    'tax' => $tax,
                    'status' => 'draft',
                ]);

                $created++;
            }

            if ($created > 0) {
                $payrolls = $this->payrollRepository->getByPeriod($payrollPeriod);
                $totalNet = $payrolls->sum('net_salary');
                if ($totalNet > 0) {
                    $this->accountingService->createPayrollJournalEntry(
                        $totalNet,
                        $payrollPeriod->name,
                        $payrollPeriod->period_end
                    );
                }
            }
        });

        return $created;
    }
}
