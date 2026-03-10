<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApproveEmployeeLeaveRequest;
use App\Http\Requests\RejectEmployeeLeaveRequest;
use App\Helpers\ListParams;
use App\Http\Requests\StoreEmployeeLeaveRequest;
use App\Http\Requests\UpdateEmployeeLeaveRequest;
use App\Models\EmployeeLeave;
use App\Services\EmployeeLeaveService;
use App\Services\EmployeeService;
use App\Services\LeaveTypeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for EmployeeLeave resource.
 */
class EmployeeLeaveController extends Controller
{
    /** @var EmployeeLeaveService */
    protected $employeeLeaveService;

    /** @var EmployeeService */
    protected $employeeService;

    /** @var LeaveTypeService */
    protected $leaveTypeService;

    public function __construct(
        EmployeeLeaveService $employeeLeaveService,
        EmployeeService $employeeService,
        LeaveTypeService $leaveTypeService
    ) {
        $this->employeeLeaveService = $employeeLeaveService;
        $this->employeeService = $employeeService;
        $this->leaveTypeService = $leaveTypeService;
    }

    /**
     * Display a listing of employee leaves.
     */
    public function index(Request $request): View
    {
        $employeeLeaves = $this->employeeLeaveService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('employee-leaves.index', compact('employeeLeaves'));
    }

    /**
     * Show the form for creating a new employee leave.
     */
    public function create(): View
    {
        $employees = $this->employeeService->all();
        $leaveTypes = $this->leaveTypeService->all();

        return view('employee-leaves.create', compact('employees', 'leaveTypes'));
    }

    /**
     * Store a newly created employee leave.
     */
    public function store(StoreEmployeeLeaveRequest $request): RedirectResponse
    {
        $this->employeeLeaveService->create($request->validated());

        return redirect()->route('employee-leaves.index')->with('success', 'Leave request created successfully.');
    }

    /**
     * Display the specified employee leave.
     */
    public function show(EmployeeLeave $employee_leave): View
    {
        $employee_leave->load(['employee', 'leaveType', 'approvedBy']);

        return view('employee-leaves.show', ['employeeLeave' => $employee_leave]);
    }

    /**
     * Show the form for editing the specified employee leave.
     */
    public function edit(EmployeeLeave $employee_leave): View
    {
        $employees = $this->employeeService->all();
        $leaveTypes = $this->leaveTypeService->all();

        return view('employee-leaves.edit', [
            'employeeLeave' => $employee_leave,
            'employees' => $employees,
            'leaveTypes' => $leaveTypes,
        ]);
    }

    /**
     * Update the specified employee leave.
     */
    public function update(UpdateEmployeeLeaveRequest $request, EmployeeLeave $employee_leave): RedirectResponse
    {
        $this->employeeLeaveService->update($employee_leave, $request->validated());

        return redirect()->route('employee-leaves.index')->with('success', 'Leave request updated successfully.');
    }

    /**
     * Remove the specified employee leave.
     */
    public function destroy(EmployeeLeave $employee_leave): RedirectResponse
    {
        $this->employeeLeaveService->delete($employee_leave);

        return redirect()->route('employee-leaves.index')->with('success', 'Leave request deleted successfully.');
    }

    /**
     * Approve a pending leave request.
     */
    public function approve(ApproveEmployeeLeaveRequest $request, EmployeeLeave $employee_leave): RedirectResponse
    {
        try {
            $remarks = $request->validated('approval_remarks');
            $remarks = is_string($remarks) ? $remarks : null;
            $this->employeeLeaveService->approve($employee_leave, $remarks);
            return redirect()->route('employee-leaves.index')->with('success', 'Leave request approved.');
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('employee-leaves.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Reject a pending leave request.
     */
    public function reject(RejectEmployeeLeaveRequest $request, EmployeeLeave $employee_leave): RedirectResponse
    {
        try {
            $remarks = $request->validated('approval_remarks');
            $remarks = is_string($remarks) ? $remarks : null;
            $this->employeeLeaveService->reject($employee_leave, $remarks);
            return redirect()->route('employee-leaves.index')->with('success', 'Leave request rejected.');
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('employee-leaves.index')->with('error', $e->getMessage());
        }
    }
}
