<?php

namespace App\Repositories;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeLeave;
use App\Models\Holiday;
use App\Models\LeaveType;
use Illuminate\Support\Facades\DB;
use App\Models\Payroll;
use App\Models\PayrollPeriod;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for ESS (Employee Self-Service) data access.
 */
class EssRepository
{
    public const PAYSLIP_SORTABLE = ['payroll_period_id', 'gross_salary', 'net_salary', 'created_at'];

    /**
     * Get paginated payslips for an employee.
     *
     * @return LengthAwarePaginator<Payroll>
     */
    public function getPayslipsForEmployee(Employee $employee, int $perPage = 15, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = Payroll::with(['payrollPeriod'])
            ->where('employee_id', $employee->id);

        if ($search) {
            $query->whereHas('payrollPeriod', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::PAYSLIP_SORTABLE, 'payroll_period_id', 'desc');
        return $query->paginate($perPage);
    }

    /**
     * Find payroll by ID for employee.
     */
    public function findPayrollForEmployee(int $payrollId, Employee $employee): ?Payroll
    {
        return Payroll::with(['payrollPeriod', 'items', 'employee.department', 'employee.position'])
            ->where('employee_id', $employee->id)
            ->find($payrollId);
    }

    public const LEAVE_REQUEST_SORTABLE = ['start_date', 'end_date', 'days', 'status', 'created_at'];

    /**
     * Get paginated leave requests for an employee.
     *
     * @return LengthAwarePaginator<EmployeeLeave>
     */
    public function getLeaveRequestsForEmployee(Employee $employee, int $perPage = 15, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = EmployeeLeave::with('leaveType')
            ->where('employee_id', $employee->id);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('status', 'like', "%{$search}%")
                    ->orWhereHas('leaveType', function ($lq) use ($search) {
                        $lq->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::LEAVE_REQUEST_SORTABLE, 'start_date', 'desc');
        return $query->paginate($perPage);
    }

    /**
     * Create a leave request for employee.
     */
    public function createLeaveRequest(array $data): EmployeeLeave
    {
        return EmployeeLeave::create($data);
    }

    public const ATTENDANCE_SORTABLE = ['date', 'time_in', 'time_out', 'total_hours'];

    /**
     * Get holidays for a given month (includes recurring holidays).
     *
     * @return Collection<int, Holiday>
     */
    public function getHolidaysForMonth(int $year, int $month): Collection
    {
        $start = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $end = Carbon::createFromDate($year, $month, 1)->endOfMonth()->endOfDay();

        return Holiday::where(function ($q) use ($start, $end, $month) {
            $q->whereBetween('date', [$start, $end])
                ->orWhere(function ($q2) use ($month) {
                    $q2->where('is_recurring', true)->whereMonth('date', $month);
                });
        })
            ->orderByRaw('strftime(\'%d\', date)')
            ->get();
    }

    /**
     * Get days in the month when employee has approved leave.
     *
     * @return array<int> Day numbers (1-31)
     */
    public function getEmployeeLeaveDaysForMonth(Employee $employee, int $year, int $month): array
    {
        $start = Carbon::createFromDate($year, $month, 1);
        $end = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $leaves = EmployeeLeave::where('employee_id', $employee->id)
            ->whereIn('status', ['approved', 'Approved'])
            ->where('start_date', '<=', $end)
            ->where('end_date', '>=', $start)
            ->get();

        $days = [];
        foreach ($leaves as $leave) {
            $leaveStart = Carbon::parse($leave->start_date)->startOfDay();
            $leaveEnd = Carbon::parse($leave->end_date)->startOfDay();
            $rangeStart = $leaveStart->lt($start) ? $start : $leaveStart;
            $rangeEnd = $leaveEnd->gt($end) ? $end : $leaveEnd;
            for ($d = $rangeStart->copy(); $d->lte($rangeEnd); $d->addDay()) {
                $days[] = (int) $d->day;
            }
        }

        return array_unique($days);
    }

    /**
     * Get employees with birthdays this month.
     *
     * @return Collection<int, Employee>
     */
    public function getBirthdaysThisMonth(int $limit = 10): Collection
    {
        return $this->getBirthdaysForMonth((int) Carbon::now()->year, (int) Carbon::now()->month, $limit);
    }

    /**
     * Get employees with birthdays in a given month.
     *
     * @return Collection<int, Employee>
     */
    public function getBirthdaysForMonth(int $year, int $month, int $limit = 10): Collection
    {
        return Employee::where('employment_status', 'Active')
            ->whereNotNull('birth_date')
            ->whereMonth('birth_date', $month)
            ->orderByRaw('strftime(\'%d\', birth_date)')
            ->limit($limit)
            ->get();
    }

    /**
     * Get paginated attendance for an employee.
     *
     * @return LengthAwarePaginator<Attendance>
     */
    public function getAttendanceForEmployee(Employee $employee, int $perPage = 15, ?string $dateFrom = null, ?string $dateTo = null, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = Attendance::where('employee_id', $employee->id);

        if ($dateFrom) {
            $query->where('date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->where('date', '<=', $dateTo);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('date', 'like', "%{$search}%")
                    ->orWhere('time_in', 'like', "%{$search}%")
                    ->orWhere('time_out', 'like', "%{$search}%")
                    ->orWhere('clock_method', 'like', "%{$search}%");
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::ATTENDANCE_SORTABLE, 'date', 'desc');
        return $query->paginate($perPage);
    }

    public const ANNOUNCEMENT_SORTABLE = ['title', 'publish_date', 'expiry_date', 'priority', 'created_at'];

    /**
     * Get published announcements.
     *
     * @return LengthAwarePaginator<Announcement>
     */
    public function getPublishedAnnouncements(int $perPage = 15, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = Announcement::with('createdBy')
            ->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('expiry_date')->orWhere('expiry_date', '>=', now()->toDateString());
            });

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('priority', 'like', "%{$search}%");
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::ANNOUNCEMENT_SORTABLE, 'publish_date', 'desc');
        return $query->paginate($perPage);
    }

    /**
     * Get all leave types.
     *
     * @return Collection<int, LeaveType>
     */
    public function getLeaveTypes(): Collection
    {
        return LeaveType::where('is_active', true)
            ->orWhereNull('is_active')
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Find employee by PIN (matches pin or employee_id).
     */
    public function findEmployeeByPin(string $pin): ?Employee
    {
        return Employee::where('employment_status', 'Active')
            ->where(function ($q) use ($pin) {
                $q->where('pin', $pin)->orWhere('employee_id', $pin);
            })
            ->first();
    }

    /**
     * Validate that the selected employee matches the given PIN.
     * PIN must match employee's pin or employee_id.
     */
    public function validateEmployeePin(int $employeeId, string $pin): ?Employee
    {
        return Employee::where('id', $employeeId)
            ->where('employment_status', 'Active')
            ->where(function ($q) use ($pin) {
                $q->where('pin', $pin)->orWhere('employee_id', $pin);
            })
            ->first();
    }

    /**
     * Get active employees for time clock selector (ordered by name).
     *
     * @return Collection<int, Employee>
     */
    public function getActiveEmployeesForTimeClock(): Collection
    {
        return Employee::where('employment_status', 'Active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get(['id', 'employee_id', 'first_name', 'last_name']);
    }

    /**
     * Create or update attendance for clock in/out.
     */
    public function createOrUpdateAttendance(array $data): Attendance
    {
        $existing = Attendance::where('employee_id', $data['employee_id'])
            ->where('date', $data['date'])
            ->first();

        if ($existing) {
            if (isset($data['time_out'])) {
                $existing->update([
                    'time_out' => $data['time_out'],
                    'clock_method' => $data['clock_method'] ?? $existing->clock_method,
                ]);
            }
            return $existing->fresh();
        }

        return Attendance::create($data);
    }
}
