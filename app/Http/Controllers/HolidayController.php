<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHolidayRequest;
use App\Http\Requests\UpdateHolidayRequest;
use App\Models\Holiday;
use App\Helpers\ListParams;
use App\Services\HolidayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Holiday resource.
 */
class HolidayController extends Controller
{
    /** @var HolidayService */
    protected $holidayService;

    public function __construct(HolidayService $holidayService)
    {
        $this->holidayService = $holidayService;
    }

    /**
     * Display a listing of holidays.
     */
    public function index(Request $request): View
    {
        $holidays = $this->holidayService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('holidays.index', compact('holidays'));
    }

    /**
     * Show the form for creating a new holiday.
     */
    public function create(): View
    {
        return view('holidays.create');
    }

    /**
     * Store a newly created holiday.
     */
    public function store(StoreHolidayRequest $request): RedirectResponse
    {
        $this->holidayService->create($request->validated());

        return redirect()->route('holidays.index')->with('success', 'Holiday created successfully.');
    }

    /**
     * Show the form for editing the specified holiday.
     */
    public function edit(Holiday $holiday): View
    {
        return view('holidays.edit', compact('holiday'));
    }

    /**
     * Update the specified holiday.
     */
    public function update(UpdateHolidayRequest $request, Holiday $holiday): RedirectResponse
    {
        $this->holidayService->update($holiday, $request->validated());

        return redirect()->route('holidays.index')->with('success', 'Holiday updated successfully.');
    }

    /**
     * Remove the specified holiday.
     */
    public function destroy(Holiday $holiday): RedirectResponse
    {
        $this->holidayService->delete($holiday);

        return redirect()->route('holidays.index')->with('success', 'Holiday deleted successfully.');
    }
}
