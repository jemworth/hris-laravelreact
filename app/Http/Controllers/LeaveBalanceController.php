<?php

namespace App\Http\Controllers;

use App\Helpers\ListParams;
use App\Http\Requests\UpdateLeaveBalanceRequest;
use App\Models\LeaveBalance;
use App\Services\EmployeeService;
use App\Services\LeaveBalanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for LeaveBalance (HR view/adjust).
 */
class LeaveBalanceController extends Controller
{
    /** @var LeaveBalanceService */
    protected $leaveBalanceService;

    /** @var EmployeeService */
    protected $employeeService;

    public function __construct(LeaveBalanceService $leaveBalanceService, EmployeeService $employeeService)
    {
        $this->leaveBalanceService = $leaveBalanceService;
        $this->employeeService = $employeeService;
    }

    /**
     * Display a listing of leave balances.
     */
    public function index(Request $request): View
    {
        $leaveBalances = $this->leaveBalanceService->paginate(
            ListParams::perPage($request),
            $request->get('employee_id') ? (int) $request->get('employee_id') : null,
            $request->get('year') ? (int) $request->get('year') : null,
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('leave-balances.index', compact('leaveBalances'));
    }

    /**
     * Show the form for editing a leave balance.
     */
    public function edit(LeaveBalance $leave_balance): View
    {
        $leave_balance->load(['employee', 'leaveType']);

        return view('leave-balances.edit', ['leaveBalance' => $leave_balance]);
    }

    /**
     * Update a leave balance (HR adjustment).
     */
    public function update(UpdateLeaveBalanceRequest $request, LeaveBalance $leave_balance): RedirectResponse
    {
        $this->leaveBalanceService->update($leave_balance, $request->validated());

        return redirect()->route('leave-balances.index')->with('success', 'Leave balance updated.');
    }

    /**
     * Initialize leave balances for all employees for current year.
     */
    public function initialize(Request $request): RedirectResponse
    {
        $year = (int) ($request->get('year') ?? now()->year);
        $count = $this->leaveBalanceService->createForAllEmployees($year);

        return redirect()->route('leave-balances.index')
            ->with('success', "Initialized {$count} leave balance records for {$year}.");
    }
}
