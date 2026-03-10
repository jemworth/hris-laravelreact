<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeLeave;
use App\Models\Payroll;
use App\Repositories\EssRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Service for ESS (Employee Self-Service) business logic.
 */
class EssService
{
    /** @var EssRepository */
    protected $repository;

    public function __construct(EssRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get paginated payslips for employee.
     *
     * @return LengthAwarePaginator<Payroll>
     */
    public function getPayslipsForEmployee(Employee $employee, int $perPage = 15, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->getPayslipsForEmployee($employee, $perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find payroll for employee (payslip view).
     */
    public function findPayrollForEmployee(int $payrollId, Employee $employee): ?Payroll
    {
        return $this->repository->findPayrollForEmployee($payrollId, $employee);
    }

    /**
     * Get paginated leave requests for employee.
     *
     * @return LengthAwarePaginator<EmployeeLeave>
     */
    public function getLeaveRequestsForEmployee(Employee $employee, int $perPage = 15, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->getLeaveRequestsForEmployee($employee, $perPage, $sortBy, $sortOrder);
    }

    /**
     * Create leave request for employee.
     */
    public function createLeaveRequest(Employee $employee, array $data): EmployeeLeave
    {
        $data['employee_id'] = $employee->id;
        $data['status'] = $data['status'] ?? 'pending';

        if (empty($data['days']) && !empty($data['start_date']) && !empty($data['end_date'])) {
            $start = Carbon::parse($data['start_date']);
            $end = Carbon::parse($data['end_date']);
            $data['days'] = $start->diffInDays($end) + 1;
        }

        return $this->repository->createLeaveRequest($data);
    }

    /**
     * Get paginated attendance for employee.
     *
     * @return LengthAwarePaginator<Attendance>
     */
    public function getAttendanceForEmployee(Employee $employee, int $perPage = 15, ?string $dateFrom = null, ?string $dateTo = null, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->getAttendanceForEmployee($employee, $perPage, $dateFrom, $dateTo, $search, $sortBy, $sortOrder);
    }

    /**
     * Get published announcements.
     *
     * @return LengthAwarePaginator<\App\Models\Announcement>
     */
    public function getPublishedAnnouncements(int $perPage = 15, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->getPublishedAnnouncements($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Get holidays for a given month.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Holiday>
     */
    public function getHolidaysForMonth(int $year, int $month): \Illuminate\Database\Eloquent\Collection
    {
        return $this->repository->getHolidaysForMonth($year, $month);
    }

    /**
     * Get days in the month when employee has approved leave.
     *
     * @return array<int>
     */
    public function getEmployeeLeaveDaysForMonth(Employee $employee, int $year, int $month): array
    {
        return $this->repository->getEmployeeLeaveDaysForMonth($employee, $year, $month);
    }

    /**
     * Get employees with birthdays this month.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Employee>
     */
    public function getBirthdaysThisMonth(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return $this->repository->getBirthdaysThisMonth($limit);
    }

    /**
     * Get employees with birthdays in a given month.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Employee>
     */
    public function getBirthdaysForMonth(int $year, int $month, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return $this->repository->getBirthdaysForMonth($year, $month, $limit);
    }

    /**
     * Get leave types for ESS leave request form.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\LeaveType>
     */
    public function getLeaveTypes(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->repository->getLeaveTypes();
    }

    /**
     * Find employee by PIN.
     */
    public function findEmployeeByPin(string $pin): ?Employee
    {
        return $this->repository->findEmployeeByPin($pin);
    }

    /**
     * Validate that the selected employee matches the given PIN.
     * PIN must match employee's pin or employee_id.
     */
    public function validateEmployeePin(int $employeeId, string $pin): ?Employee
    {
        return $this->repository->validateEmployeePin($employeeId, $pin);
    }

    /**
     * Get active employees for time clock selector.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Employee>
     */
    public function getActiveEmployeesForTimeClock(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->repository->getActiveEmployeesForTimeClock();
    }

    /**
     * Clock in employee.
     *
     * @param  string  $clockMethod  PIN or ESS (logged-in)
     */
    public function clockIn(Employee $employee, string $clockMethod = 'PIN'): Attendance
    {
        $today = Carbon::today()->toDateString();
        $now = Carbon::now()->format('H:i:s');

        return $this->repository->createOrUpdateAttendance([
            'employee_id' => $employee->id,
            'date' => $today,
            'time_in' => $now,
            'clock_method' => $clockMethod,
        ]);
    }

    /**
     * Clock out employee. Computes total_hours and overtime_hours.
     *
     * @param  string  $clockMethod  PIN or ESS (logged-in)
     */
    public function clockOut(Employee $employee, string $clockMethod = 'PIN'): ?Attendance
    {
        $today = Carbon::today()->toDateString();
        $now = Carbon::now()->format('H:i:s');

        $existing = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        if (!$existing || $existing->time_out) {
            return null;
        }

        $timeIn = Carbon::parse($existing->date->format('Y-m-d') . ' ' . $existing->time_in);
        $timeOut = Carbon::parse($existing->date->format('Y-m-d') . ' ' . $now);
        $totalHours = round($timeOut->diffInMinutes($timeIn) / 60, 2);

        $regularHours = $this->getRegularHoursForEmployee($employee);
        $overtimeHours = max(0, round($totalHours - $regularHours, 2));

        $existing->update([
            'time_out' => $now,
            'total_hours' => $totalHours,
            'overtime_hours' => $overtimeHours,
            'clock_method' => $clockMethod,
        ]);

        return $existing->fresh();
    }

    /**
     * Get regular work hours for employee (from shift or default 8).
     */
    protected function getRegularHoursForEmployee(Employee $employee): float
    {
        $shift = $employee->shift;
        if ($shift && $shift->start_time && $shift->end_time) {
            $start = Carbon::parse($shift->start_time);
            $end = Carbon::parse($shift->end_time);
            $breakMins = (int) ($shift->break_minutes ?? 0);
            return max(0, round(($end->diffInMinutes($start) - $breakMins) / 60, 2));
        }
        return 8.0;
    }

    /**
     * Get today's attendance status for employee (for modal display).
     */
    public function getTodayAttendance(Employee $employee): ?Attendance
    {
        return Attendance::where('employee_id', $employee->id)
            ->where('date', Carbon::today()->toDateString())
            ->first();
    }
}
