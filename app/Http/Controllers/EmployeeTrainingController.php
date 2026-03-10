<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignEmployeesToTrainingRequest;
use App\Models\Training;
use App\Services\TrainingService;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for assigning employees to trainings.
 */
class EmployeeTrainingController extends Controller
{
    /** @var TrainingService */
    protected $trainingService;

    public function __construct(TrainingService $trainingService)
    {
        $this->trainingService = $trainingService;
    }

    /**
     * Assign employees to a training.
     */
    public function store(AssignEmployeesToTrainingRequest $request, Training $training): RedirectResponse
    {
        $validated = $request->validated();
        $employeeIds = $validated['employee_ids'] ?? [];
        $employeeIds = collect($employeeIds)->flatten()->map(fn ($id) => (int) $id)->filter()->values()->all();

        $count = $this->trainingService->assignEmployees($training, $employeeIds);

        return redirect()
            ->route('trainings.show', $training)
            ->with('success', "{$count} employee(s) assigned to training.");
    }

    /**
     * Unassign employee from training.
     */
    public function destroy(Training $training, int $employee_training): RedirectResponse
    {
        $this->trainingService->unassignEmployee($employee_training);

        return redirect()
            ->route('trainings.show', $training)
            ->with('success', 'Employee removed from training.');
    }
}
