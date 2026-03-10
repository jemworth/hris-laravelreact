<?php

namespace App\Http\Controllers;

use App\Helpers\ListParams;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Support\Facades\Storage;
use App\Services\DepartmentService;
use App\Services\EmployeeService;
use App\Services\PositionService;
use App\Services\ShiftService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Employee resource.
 */
class EmployeeController extends Controller
{
    /** @var EmployeeService */
    protected $employeeService;

    /** @var DepartmentService */
    protected $departmentService;

    /** @var PositionService */
    protected $positionService;

    /** @var ShiftService */
    protected $shiftService;

    public function __construct(
        EmployeeService $employeeService,
        DepartmentService $departmentService,
        PositionService $positionService,
        ShiftService $shiftService
    ) {
        $this->employeeService = $employeeService;
        $this->departmentService = $departmentService;
        $this->positionService = $positionService;
        $this->shiftService = $shiftService;
    }

    /**
     * Display a listing of employees.
     */
    public function index(Request $request): View
    {
        $employees = $this->employeeService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create(): View
    {
        $departments = $this->departmentService->all();
        $positions = $this->positionService->all();
        $shifts = $this->shiftService->all();
        $employee = null;

        return view('employees.create', compact('departments', 'positions', 'shifts', 'employee'));
    }

    /**
     * Store a newly created employee.
     */
    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('employee-photos', 'public');
        }
        unset($data['photo']);
        $result = $this->employeeService->create($data);
        $msg = $result['login_created']
            ? 'Employee created successfully. Login account created (username: ' . $result['employee']->employee_id . ').'
            : 'Employee created successfully.';

        return redirect()->route('employees.index')->with('success', $msg);
    }

    /**
     * Display the specified employee.
     */
    public function show(Employee $employee): View
    {
        $employee->load(['department', 'position', 'assignedAssets']);

        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(Employee $employee): View
    {
        $employee->load('user');
        $departments = $this->departmentService->all();
        $positions = $this->positionService->all();
        $shifts = $this->shiftService->all();

        return view('employees.edit', compact('employee', 'departments', 'positions', 'shifts'));
    }

    /**
     * Update the specified employee.
     */
    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('photo')) {
            if ($employee->photo_path) {
                Storage::disk('public')->delete($employee->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('employee-photos', 'public');
        }
        unset($data['photo']);

        // Preserve existing value for NOT NULL columns when empty
        if (array_key_exists('employment_status', $data) && ($data['employment_status'] === null || $data['employment_status'] === '')) {
            unset($data['employment_status']);
        }

        $result = $this->employeeService->update($employee, $data);
        $msg = $result['login_created']
            ? 'Employee updated successfully. Login account created (username: ' . $result['employee']->employee_id . ').'
            : 'Employee updated successfully.';

        return redirect()->route('employees.index')->with('success', $msg);
    }

    /**
     * Remove the specified employee.
     */
    public function destroy(Employee $employee): RedirectResponse
    {
        $this->employeeService->delete($employee);

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
