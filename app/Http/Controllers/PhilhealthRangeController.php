<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePhilhealthRangeRequest;
use App\Http\Requests\UpdatePhilhealthRangeRequest;
use App\Models\PhilhealthContributionRange;
use App\Helpers\ListParams;
use App\Services\PhilhealthRangeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for PhilHealth contribution range resource.
 */
class PhilhealthRangeController extends Controller
{
    /** @var PhilhealthRangeService */
    protected $philhealthRangeService;

    public function __construct(PhilhealthRangeService $philhealthRangeService)
    {
        $this->philhealthRangeService = $philhealthRangeService;
    }

    /**
     * Display a listing of PhilHealth ranges.
     */
    public function index(Request $request): View
    {
        $philhealthRanges = $this->philhealthRangeService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('philhealth-ranges.index', compact('philhealthRanges'));
    }

    /**
     * Show the form for creating a new PhilHealth range.
     */
    public function create(): View
    {
        return view('philhealth-ranges.create');
    }

    /**
     * Store a newly created PhilHealth range.
     */
    public function store(StorePhilhealthRangeRequest $request): RedirectResponse
    {
        $this->philhealthRangeService->create($request->validated());

        return redirect()->route('philhealth-ranges.index')->with('success', 'PhilHealth range created successfully.');
    }

    /**
     * Show the form for editing the specified PhilHealth range.
     */
    public function edit(PhilhealthContributionRange $philhealth_range): View
    {
        return view('philhealth-ranges.edit', ['philhealthRange' => $philhealth_range]);
    }

    /**
     * Update the specified PhilHealth range.
     */
    public function update(UpdatePhilhealthRangeRequest $request, PhilhealthContributionRange $philhealth_range): RedirectResponse
    {
        $this->philhealthRangeService->update($philhealth_range, $request->validated());

        return redirect()->route('philhealth-ranges.index')->with('success', 'PhilHealth range updated successfully.');
    }

    /**
     * Remove the specified PhilHealth range.
     */
    public function destroy(PhilhealthContributionRange $philhealth_range): RedirectResponse
    {
        $this->philhealthRangeService->delete($philhealth_range);

        return redirect()->route('philhealth-ranges.index')->with('success', 'PhilHealth range deleted successfully.');
    }
}
