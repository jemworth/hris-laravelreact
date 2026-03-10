<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAllowanceTypeRequest;
use App\Http\Requests\UpdateAllowanceTypeRequest;
use App\Models\AllowanceType;
use App\Services\AllowanceTypeService;
use App\Helpers\ListParams;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for AllowanceType resource.
 */
class AllowanceTypeController extends Controller
{
    /** @var AllowanceTypeService */
    protected $allowanceTypeService;

    public function __construct(AllowanceTypeService $allowanceTypeService)
    {
        $this->allowanceTypeService = $allowanceTypeService;
    }

    /**
     * Display a listing of allowance types.
     */
    public function index(Request $request): View
    {
        $allowanceTypes = $this->allowanceTypeService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('allowance-types.index', compact('allowanceTypes'));
    }

    /**
     * Show the form for creating a new allowance type.
     */
    public function create(): View
    {
        return view('allowance-types.create');
    }

    /**
     * Store a newly created allowance type.
     */
    public function store(StoreAllowanceTypeRequest $request): RedirectResponse
    {
        $this->allowanceTypeService->create($request->validated());

        return redirect()->route('allowance-types.index')->with('success', 'Allowance type created successfully.');
    }

    /**
     * Show the form for editing the specified allowance type.
     */
    public function edit(AllowanceType $allowance_type): View
    {
        return view('allowance-types.edit', ['allowanceType' => $allowance_type]);
    }

    /**
     * Update the specified allowance type.
     */
    public function update(UpdateAllowanceTypeRequest $request, AllowanceType $allowance_type): RedirectResponse
    {
        $this->allowanceTypeService->update($allowance_type, $request->validated());

        return redirect()->route('allowance-types.index')->with('success', 'Allowance type updated successfully.');
    }

    /**
     * Remove the specified allowance type.
     */
    public function destroy(AllowanceType $allowance_type): RedirectResponse
    {
        $this->allowanceTypeService->delete($allowance_type);

        return redirect()->route('allowance-types.index')->with('success', 'Allowance type deleted successfully.');
    }
}
