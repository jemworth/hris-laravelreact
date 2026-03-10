<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTrainingRequest;
use App\Http\Requests\UpdateTrainingRequest;
use App\Models\Training;
use App\Services\TrainingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Training resource.
 */
class TrainingController extends Controller
{
    /** @var TrainingService */
    protected $trainingService;

    public function __construct(TrainingService $trainingService)
    {
        $this->trainingService = $trainingService;
    }

    /**
     * Display a listing of trainings.
     */
    public function index(Request $request): View
    {
        $trainings = $this->trainingService->paginate(
            \App\Helpers\ListParams::perPage($request),
            $request->get('search'),
            \App\Helpers\ListParams::sortBy($request),
            \App\Helpers\ListParams::sortOrder($request)
        );

        return view('trainings.index', compact('trainings'));
    }

    /**
     * Show the form for creating a new training.
     */
    public function create(): View
    {
        return view('trainings.create');
    }

    /**
     * Store a newly created training.
     */
    public function store(StoreTrainingRequest $request): RedirectResponse
    {
        $this->trainingService->create($request->validated());

        return redirect()->route('trainings.index')->with('success', 'Training created successfully.');
    }

    /**
     * Display the specified training with assigned employees.
     */
    public function show(Training $training): View
    {
        $training = $this->trainingService->findWithEmployees($training->id) ?? $training;
        $employees = $this->trainingService->getEmployeesForDropdown();

        return view('trainings.show', compact('training', 'employees'));
    }

    /**
     * Show the form for editing the specified training.
     */
    public function edit(Training $training): View
    {
        return view('trainings.edit', ['training' => $training]);
    }

    /**
     * Update the specified training.
     */
    public function update(UpdateTrainingRequest $request, Training $training): RedirectResponse
    {
        $this->trainingService->update($training, $request->validated());

        return redirect()->route('trainings.show', $training)->with('success', 'Training updated successfully.');
    }

    /**
     * Remove the specified training.
     */
    public function destroy(Training $training): RedirectResponse
    {
        $this->trainingService->delete($training);

        return redirect()->route('trainings.index')->with('success', 'Training deleted successfully.');
    }
}
