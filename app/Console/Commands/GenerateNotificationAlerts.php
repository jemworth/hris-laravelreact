<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\PayrollPeriod;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Generate notification alerts (missing time card, leave balance low, etc.).
 */
class GenerateNotificationAlerts extends Command
{
    protected $signature = 'notifications:generate';

    protected $description = 'Generate notification alerts for missing time cards, low leave balance, payroll ready, contract renewal';

    /** @var NotificationService */
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle(): int
    {
        $today = Carbon::today();

        // Missing time card - employees with no attendance today
        $presentIds = Attendance::where('date', $today)->pluck('employee_id')->unique();
        $activeEmployees = Employee::where('employment_status', 'Active')
            ->whereNotNull('user_id')
            ->whereNotIn('id', $presentIds)
            ->get();

        foreach ($activeEmployees as $emp) {
            if ($emp->user_id) {
                $this->notificationService->create(
                    $emp->user,
                    'missing_time_card',
                    'Missing Time Card',
                    "No attendance recorded for {$emp->full_name} today.",
                    ['employee_id' => $emp->id]
                );
            }
        }

        // Leave balance low - employees with <= 3 days remaining
        $lowBalances = LeaveBalance::with(['employee.user', 'leaveType'])
            ->where('balance', '<=', 3)
            ->where('balance', '>', 0)
            ->get();

        foreach ($lowBalances as $lb) {
            if ($lb->employee && $lb->employee->user_id) {
                $this->notificationService->create(
                    $lb->employee->user,
                    'leave_balance_low',
                    'Leave Balance Low',
                    ($lb->leaveType ? $lb->leaveType->name : 'Leave') . ": {$lb->balance} day(s) remaining.",
                    ['leave_balance_id' => $lb->id]
                );
            }
        }

        // Payroll ready - notify admins when payroll period is ready
        $readyPeriod = PayrollPeriod::where('status', 'Processing')
            ->where('period_end', '<=', $today)
            ->first();

        if ($readyPeriod) {
            $admins = User::role('admin')->get();
            foreach ($admins as $admin) {
                $this->notificationService->create(
                    $admin,
                    'payroll_ready',
                    'Payroll Ready',
                    "Payroll period {$readyPeriod->name} is ready for review.",
                    ['payroll_period_id' => $readyPeriod->id]
                );
            }
        }

        // Contract renewal - documents expiring in 30 days
        $expiringContracts = \App\Models\EmployeeDocument::with('employee.user')
            ->where('type', 'Contract')
            ->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [$today, $today->copy()->addDays(30)])
            ->get();

        foreach ($expiringContracts as $doc) {
            $user = ($doc->employee && $doc->employee->user) ? $doc->employee->user : User::role('admin')->first();
            if ($user) {
                $this->notificationService->create(
                    $user,
                    'contract_renewal',
                    'Contract Renewal',
                    'Contract for ' . ($doc->employee ? $doc->employee->full_name : 'Employee') . ' expires on ' . $doc->expiry_date->format('M d, Y') . '.',
                    ['employee_document_id' => $doc->id]
                );
            }
        }

        return Command::SUCCESS;
    }
}
