<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShiftRequest;
use App\Http\Requests\UpdateShiftRequest;
use App\Models\Shift;
use App\Helpers\ListParams;
use App\Services\ShiftService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Shift resource.
 */
class ShiftController extends Controller
{
    /** @var ShiftService */
    protected $shiftService;

    public function __construct(ShiftService $shiftService)
    {
        $this->shiftService = $shiftService;
    }

    /**
     * Display a listing of shifts.
     */
    public function index(Request $request): View
    {
        $shifts = $this->shiftService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('shifts.index', compact('shifts'));
    }

    /**
     * Show the form for creating a new shift.
     */
    public function create(): View
    {
        return view('shifts.create');
    }

    /**
     * Store a newly created shift.
     */
    public function store(StoreShiftRequest $request): RedirectResponse
    {
        $this->shiftService->create($request->validated());

        return redirect()->route('shifts.index')->with('success', 'Shift created successfully.');
    }

    /**
     * Show the form for editing the specified shift.
     */
    public function edit(Shift $shift): View
    {
        return view('shifts.edit', ['shift' => $shift]);
    }

    /**
     * Update the specified shift.
     */
    public function update(UpdateShiftRequest $request, Shift $shift): RedirectResponse
    {
        $this->shiftService->update($shift, $request->validated());

        return redirect()->route('shifts.index')->with('success', 'Shift updated successfully.');
    }

    /**
     * Remove the specified shift.
     */
    public function destroy(Shift $shift): RedirectResponse
    {
        $this->shiftService->delete($shift);

        return redirect()->route('shifts.index')->with('success', 'Shift deleted successfully.');
    }
}
