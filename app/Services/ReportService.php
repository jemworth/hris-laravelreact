<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\EmployeeLeave;
use App\Models\LeaveType;
use App\Models\Payroll;
use App\Models\PayrollPeriod;
use App\Models\PerformanceReview;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Service for report data aggregation and business logic.
 */
class ReportService
{
    /**
     * Get employee demographics data.
     *
     * @return array<string, mixed>
     */
    public function employeeDemographics(?string $startDate, ?string $endDate, ?int $departmentId): array
    {
        $query = Employee::where('employment_status', 'Active')
            ->with(['department', 'position']);

        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        $employees = $query->get();

        $byDepartment = $employees->groupBy('department_id')->map(function ($group) {
            return $group->count();
        });

        $byGender = $employees->groupBy('gender')->map(function ($group) {
            return $group->count();
        });

        return [
            'employees' => $employees,
            'by_department' => $byDepartment,
            'by_gender' => $byGender,
            'total' => $employees->count(),
        ];
    }

    /**
     * Get attendance summary data.
     *
     * @return array<string, mixed>
     */
    public function attendanceSummary(?string $startDate, ?string $endDate, ?int $departmentId): array
    {
        $start = $startDate ? Carbon::parse($startDate) : Carbon::now()->startOfMonth();
        $end = $endDate ? Carbon::parse($endDate) : Carbon::now()->endOfMonth();

        $query = Attendance::whereBetween('date', [$start, $end])
            ->with(['employee.department']);

        if ($departmentId) {
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $departmentId));
        }

        $records = $query->get();

        $byDate = $records->groupBy(fn ($r) => $r->date->format('Y-m-d'))->map(fn ($g) => $g->count());
        $byEmployee = $records->groupBy('employee_id')->map(fn ($g) => $g->count());

        return [
            'records' => $records,
            'by_date' => $byDate,
            'by_employee' => $byEmployee,
            'total_days' => $records->count(),
            'date_range' => [$start, $end],
        ];
    }

    /**
     * Get leave utilization data.
     *
     * @return array<string, mixed>
     */
    public function leaveUtilization(?string $startDate, ?string $endDate, ?int $departmentId): array
    {
        $start = $startDate ? Carbon::parse($startDate) : Carbon::now()->startOfYear();
        $end = $endDate ? Carbon::parse($endDate) : Carbon::now()->endOfYear();

        $query = EmployeeLeave::whereIn('status', ['approved', 'pending'])
            ->whereBetween('start_date', [$start, $end])
            ->with(['employee.department', 'leaveType']);

        if ($departmentId) {
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $departmentId));
        }

        $leaves = $query->get();

        $byType = $leaves->groupBy('leave_type_id')->map(function ($group) {
            return ['count' => $group->count(), 'days' => $group->sum('days')];
        });

        return [
            'leaves' => $leaves,
            'by_type' => $byType,
            'total_days' => $leaves->sum('days'),
            'date_range' => [$start, $end],
        ];
    }

    /**
     * Get payroll register data.
     *
     * @return array<string, mixed>
     */
    public function payrollRegister(?string $startDate, ?string $endDate, ?int $departmentId): array
    {
        $query = Payroll::with(['employee.department', 'payrollPeriod']);

        if ($startDate && $endDate) {
            $query->whereHas('payrollPeriod', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('period_start', [$startDate, $endDate])
                    ->orWhereBetween('period_end', [$startDate, $endDate]);
            });
        } else {
            $period = PayrollPeriod::whereIn('status', ['Processing', 'Completed', 'Posted'])
                ->orderByDesc('period_end')->first();
            if ($period) {
                $query->where('payroll_period_id', $period->id);
            }
        }

        if ($departmentId) {
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $departmentId));
        }

        $payrolls = $query->get();

        return [
            'payrolls' => $payrolls,
            'total_gross' => $payrolls->sum('gross_salary'),
            'total_net' => $payrolls->sum('net_salary'),
            'total_deductions' => $payrolls->sum('total_deductions'),
        ];
    }

    /**
     * Get tax/contributions data.
     *
     * @return array<string, mixed>
     */
    public function taxContributions(?string $startDate, ?string $endDate, ?int $departmentId): array
    {
        $query = Payroll::with(['employee.department', 'payrollPeriod']);

        if ($startDate && $endDate) {
            $query->whereHas('payrollPeriod', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('period_start', [$startDate, $endDate])
                    ->orWhereBetween('period_end', [$startDate, $endDate]);
            });
        } else {
            $period = PayrollPeriod::whereIn('status', ['Processing', 'Completed', 'Posted'])
                ->orderByDesc('period_end')->first();
            if ($period) {
                $query->where('payroll_period_id', $period->id);
            }
        }

        if ($departmentId) {
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $departmentId));
        }

        $payrolls = $query->get();

        return [
            'payrolls' => $payrolls,
            'total_sss' => $payrolls->sum('sss'),
            'total_philhealth' => $payrolls->sum('philhealth'),
            'total_pagibig' => $payrolls->sum('pagibig'),
            'total_tax' => $payrolls->sum('tax'),
        ];
    }

    /**
     * Get performance trends data.
     *
     * @return array<string, mixed>
     */
    public function performanceTrends(?string $startDate, ?string $endDate, ?int $departmentId): array
    {
        $query = PerformanceReview::with(['employee.department']);

        if ($startDate && $endDate) {
            $query->whereBetween('review_date', [$startDate, $endDate]);
        } else {
            $query->where('review_date', '>=', Carbon::now()->subMonths(12));
        }

        if ($departmentId) {
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $departmentId));
        }

        $reviews = $query->get();

        $byMonth = $reviews->groupBy(fn ($r) => Carbon::parse($r->review_date)->format('Y-m'))->map(function ($group) {
            return ['count' => $group->count(), 'avg_rating' => round($group->avg('overall_rating'), 2)];
        });

        return [
            'reviews' => $reviews,
            'by_month' => $byMonth,
            'avg_rating' => round($reviews->avg('overall_rating'), 2),
        ];
    }
}
