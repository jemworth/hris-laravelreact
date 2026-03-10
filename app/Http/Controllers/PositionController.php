<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePositionRequest;
use App\Http\Requests\UpdatePositionRequest;
use App\Models\Position;
use App\Services\DepartmentService;
use App\Services\PositionService;
use App\Helpers\ListParams;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Position resource.
 */
class PositionController extends Controller
{
    /** @var PositionService */
    protected $positionService;

    /** @var DepartmentService */
    protected $departmentService;

    public function __construct(PositionService $positionService, DepartmentService $departmentService)
    {
        $this->positionService = $positionService;
        $this->departmentService = $departmentService;
    }

    /**
     * Display a listing of positions.
     */
    public function index(Request $request): View
    {
        $positions = $this->positionService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('positions.index', compact('positions'));
    }

    /**
     * Show the form for creating a new position.
     */
    public function create(): View
    {
        $departments = $this->departmentService->all();

        return view('positions.create', compact('departments'));
    }

    /**
     * Store a newly created position.
     */
    public function store(StorePositionRequest $request): RedirectResponse
    {
        $this->positionService->create($request->validated());

        return redirect()->route('positions.index')->with('success', 'Position created successfully.');
    }

    /**
     * Show the form for editing the specified position.
     */
    public function edit(Position $position): View
    {
        $departments = $this->departmentService->all();

        return view('positions.edit', compact('position', 'departments'));
    }

    /**
     * Update the specified position.
     */
    public function update(UpdatePositionRequest $request, Position $position): RedirectResponse
    {
        $this->positionService->update($position, $request->validated());

        return redirect()->route('positions.index')->with('success', 'Position updated successfully.');
    }

    /**
     * Remove the specified position.
     */
    public function destroy(Position $position): RedirectResponse
    {
        $this->positionService->delete($position);

        return redirect()->route('positions.index')->with('success', 'Position deleted successfully.');
    }
}
