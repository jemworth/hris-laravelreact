<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDeductionTypeRequest;
use App\Http\Requests\UpdateDeductionTypeRequest;
use App\Models\DeductionType;
use App\Helpers\ListParams;
use App\Services\DeductionTypeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for DeductionType resource.
 */
class DeductionTypeController extends Controller
{
    /** @var DeductionTypeService */
    protected $deductionTypeService;

    public function __construct(DeductionTypeService $deductionTypeService)
    {
        $this->deductionTypeService = $deductionTypeService;
    }

    /**
     * Display a listing of deduction types.
     */
    public function index(Request $request): View
    {
        $deductionTypes = $this->deductionTypeService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('deduction-types.index', compact('deductionTypes'));
    }

    /**
     * Show the form for creating a new deduction type.
     */
    public function create(): View
    {
        return view('deduction-types.create');
    }

    /**
     * Store a newly created deduction type.
     */
    public function store(StoreDeductionTypeRequest $request): RedirectResponse
    {
        $this->deductionTypeService->create($request->validated());

        return redirect()->route('deduction-types.index')->with('success', 'Deduction type created successfully.');
    }

    /**
     * Show the form for editing the specified deduction type.
     */
    public function edit(DeductionType $deduction_type): View
    {
        return view('deduction-types.edit', ['deductionType' => $deduction_type]);
    }

    /**
     * Update the specified deduction type.
     */
    public function update(UpdateDeductionTypeRequest $request, DeductionType $deduction_type): RedirectResponse
    {
        $this->deductionTypeService->update($deduction_type, $request->validated());

        return redirect()->route('deduction-types.index')->with('success', 'Deduction type updated successfully.');
    }

    /**
     * Remove the specified deduction type.
     */
    public function destroy(DeductionType $deduction_type): RedirectResponse
    {
        $this->deductionTypeService->delete($deduction_type);

        return redirect()->route('deduction-types.index')->with('success', 'Deduction type deleted successfully.');
    }
}
