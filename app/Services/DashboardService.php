<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\EmployeeLeave;
use App\Models\Holiday;
use App\Models\Payroll;
use App\Models\PayrollPeriod;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for dashboard business logic and metrics.
 */
class DashboardService
{
    /** @var ComplianceService */
    protected $complianceService;

    public function __construct(ComplianceService $complianceService)
    {
        $this->complianceService = $complianceService;
    }
    /**
     * Get dashboard metrics (employee count, attendance today, pending leaves, payroll summary, etc.).
     *
     * @return array<string, mixed>
     */
    public function getMetrics(): array
    {
        $today = Carbon::today();
        $activeCount = Employee::where('employment_status', 'Active')->count();
        $attendanceToday = Attendance::where('date', $today)->count();
        $pendingLeaves = EmployeeLeave::whereIn('status', ['pending', 'Pending'])->count();
        $onLeaveToday = $this->getOnLeaveTodayCount($today);
        $recentTimeLogs = $this->getRecentTimeLogs($today, 10);

        return [
            'employee_count' => $activeCount,
            'attendance_today' => $attendanceToday,
            'present_today' => $attendanceToday,
            'on_leave_today' => $onLeaveToday,
            'pending_leaves' => $pendingLeaves,
            'pending_approvals' => $pendingLeaves,
            'payroll_summary' => $this->getPayrollSummary(),
            'absence_rate' => $this->getAbsenceRate($activeCount, $attendanceToday),
            'payroll_cost_this_month' => $this->getPayrollCostThisMonth(),
            'leaves_pending_list' => EmployeeLeave::whereIn('status', ['pending', 'Pending'])
                ->with(['employee', 'leaveType'])
                ->orderBy('start_date')
                ->limit(10)
                ->get(),
            'recent_time_logs' => $recentTimeLogs,
            'missing_attendance_count' => $this->getMissingAttendanceCount($today),
            'expiring_documents_count' => $this->complianceService->getExpiringCount(),
            'birthdays_this_month' => $this->getBirthdaysThisMonth(),
        ];
    }

    /**
     * Get count of employees on approved leave today.
     */
    protected function getOnLeaveTodayCount(Carbon $today): int
    {
        return EmployeeLeave::whereIn('status', ['approved', 'Approved'])
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->count();
    }

    /**
     * Get recent time logs (clock in/out) for today, sorted by time descending.
     *
     * @return array<int, array{name: string, type: string, time: string}>
     */
    protected function getRecentTimeLogs(Carbon $today, int $limit = 10): array
    {
        $records = Attendance::where('date', $today)
            ->with('employee')
            ->get();

        $logs = [];
        foreach ($records as $a) {
            $name = optional($a->employee)->full_name ?? '—';
            if ($a->time_out) {
                $logs[] = [
                    'name' => $name,
                    'type' => 'OUT',
                    'time' => Carbon::parse($a->time_out)->format('g:i A'),
                    'sort' => $a->time_out,
                ];
            }
            if ($a->time_in) {
                $logs[] = [
                    'name' => $name,
                    'type' => 'IN',
                    'time' => Carbon::parse($a->time_in)->format('g:i A'),
                    'sort' => $a->time_in,
                ];
            }
        }

        usort($logs, function ($a, $b) {
            return strcmp((string) $b['sort'], (string) $a['sort']);
        });

        $logs = array_map(fn ($l) => ['name' => $l['name'], 'type' => $l['type'], 'time' => $l['time']], $logs);

        return array_slice($logs, 0, $limit);
    }

    /**
     * Get holidays for a given month.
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
            ->with(['department'])
            ->limit($limit)
            ->get();
    }

    /**
     * Get days in the month when any employee has approved leave.
     *
     * @return array<int> Day numbers (1-31)
     */
    public function getAllLeaveDaysForMonth(int $year, int $month): array
    {
        $start = Carbon::createFromDate($year, $month, 1);
        $end = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $leaves = EmployeeLeave::whereIn('status', ['approved', 'Approved'])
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
     * Get absence rate (employees not in attendance today vs active).
     */
    protected function getAbsenceRate(int $activeCount, int $attendanceToday): float
    {
        if ($activeCount <= 0) {
            return 0;
        }

        return round((($activeCount - $attendanceToday) / $activeCount) * 100, 1);
    }

    /**
     * Get payroll cost for current month.
     */
    protected function getPayrollCostThisMonth(): float
    {
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $total = Payroll::whereHas('payrollPeriod', function ($q) use ($start, $end) {
            $q->whereBetween('period_start', [$start, $end])
                ->orWhereBetween('period_end', [$start, $end]);
        })->sum('net_salary');

        return (float) $total;
    }

    /**
     * Get count of active employees with no attendance today.
     */
    protected function getMissingAttendanceCount(Carbon $today): int
    {
        $presentIds = Attendance::where('date', $today)->pluck('employee_id');
        $activeCount = Employee::where('employment_status', 'Active')->count();

        return max(0, $activeCount - $presentIds->unique()->count());
    }

    /**
     * Get employees with birthdays this month.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Employee>
     */
    protected function getBirthdaysThisMonth()
    {
        return Employee::where('employment_status', 'Active')
            ->whereNotNull('birth_date')
            ->whereMonth('birth_date', Carbon::now()->month)
            ->orderByRaw('strftime(\'%d\', birth_date)')
            ->with(['department'])
            ->limit(10)
            ->get();
    }

    /**
     * Get payroll summary for current/latest period.
     */
    protected function getPayrollSummary(): array
    {
        $period = PayrollPeriod::whereIn('status', ['Processing', 'Completed', 'Posted'])
            ->orderByDesc('period_end')
            ->first();

        if (!$period) {
            return [
                'period_name' => null,
                'employee_count' => 0,
                'total_net' => 0,
                'total_gross' => 0,
            ];
        }

        $payrolls = Payroll::where('payroll_period_id', $period->id)->get();

        return [
            'period_name' => $period->name,
            'employee_count' => $payrolls->count(),
            'total_net' => $payrolls->sum('net_salary'),
            'total_gross' => $payrolls->sum('gross_salary'),
        ];
    }
}
