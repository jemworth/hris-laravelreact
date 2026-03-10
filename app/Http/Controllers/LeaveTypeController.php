<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeaveTypeRequest;
use App\Http\Requests\UpdateLeaveTypeRequest;
use App\Models\LeaveType;
use App\Helpers\ListParams;
use App\Services\LeaveTypeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for LeaveType resource.
 */
class LeaveTypeController extends Controller
{
    /** @var LeaveTypeService */
    protected $leaveTypeService;

    public function __construct(LeaveTypeService $leaveTypeService)
    {
        $this->leaveTypeService = $leaveTypeService;
    }

    /**
     * Display a listing of leave types.
     */
    public function index(Request $request): View
    {
        $leaveTypes = $this->leaveTypeService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('leave-types.index', compact('leaveTypes'));
    }

    /**
     * Show the form for creating a new leave type.
     */
    public function create(): View
    {
        return view('leave-types.create');
    }

    /**
     * Store a newly created leave type.
     */
    public function store(StoreLeaveTypeRequest $request): RedirectResponse
    {
        $this->leaveTypeService->create($request->validated());

        return redirect()->route('leave-types.index')->with('success', 'Leave type created successfully.');
    }

    /**
     * Show the form for editing the specified leave type.
     */
    public function edit(LeaveType $leave_type): View
    {
        return view('leave-types.edit', ['leaveType' => $leave_type]);
    }

    /**
     * Update the specified leave type.
     */
    public function update(UpdateLeaveTypeRequest $request, LeaveType $leave_type): RedirectResponse
    {
        $this->leaveTypeService->update($leave_type, $request->validated());

        return redirect()->route('leave-types.index')->with('success', 'Leave type updated successfully.');
    }

    /**
     * Remove the specified leave type.
     */
    public function destroy(LeaveType $leave_type): RedirectResponse
    {
        $this->leaveTypeService->delete($leave_type);

        return redirect()->route('leave-types.index')->with('success', 'Leave type deleted successfully.');
    }
}
