<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePerformanceGoalRequest;
use App\Http\Requests\UpdatePerformanceGoalRequest;
use App\Models\PerformanceGoal;
use App\Services\EmployeeService;
use App\Services\PerformanceGoalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for PerformanceGoal resource.
 */
class PerformanceGoalController extends Controller
{
    /** @var PerformanceGoalService */
    protected $performanceGoalService;

    /** @var EmployeeService */
    protected $employeeService;

    public function __construct(PerformanceGoalService $performanceGoalService, EmployeeService $employeeService)
    {
        $this->performanceGoalService = $performanceGoalService;
        $this->employeeService = $employeeService;
    }

    public function index(Request $request): View
    {
        $performanceGoals = $this->performanceGoalService->paginate(
            \App\Helpers\ListParams::perPage($request),
            $request->get('employee_id') ? (int) $request->get('employee_id') : null,
            $request->get('search'),
            \App\Helpers\ListParams::sortBy($request),
            \App\Helpers\ListParams::sortOrder($request)
        );

        return view('performance-goals.index', compact('performanceGoals'));
    }

    public function create(): View
    {
        $employees = $this->employeeService->all();

        return view('performance-goals.create', compact('employees'));
    }

    public function store(StorePerformanceGoalRequest $request): RedirectResponse
    {
        $this->performanceGoalService->create($request->validated());

        return redirect()->route('performance-goals.index')->with('success', 'Performance goal created.');
    }

    public function edit(PerformanceGoal $performance_goal): View
    {
        $employees = $this->employeeService->all();

        return view('performance-goals.edit', ['performanceGoal' => $performance_goal, 'employees' => $employees]);
    }

    public function update(UpdatePerformanceGoalRequest $request, PerformanceGoal $performance_goal): RedirectResponse
    {
        $this->performanceGoalService->update($performance_goal, $request->validated());

        return redirect()->route('performance-goals.index')->with('success', 'Performance goal updated.');
    }

    public function destroy(PerformanceGoal $performance_goal): RedirectResponse
    {
        $this->performanceGoalService->delete($performance_goal);

        return redirect()->route('performance-goals.index')->with('success', 'Performance goal deleted.');
    }
}
