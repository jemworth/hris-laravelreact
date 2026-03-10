<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePagibigRangeRequest;
use App\Http\Requests\UpdatePagibigRangeRequest;
use App\Models\PagibigContributionRange;
use App\Helpers\ListParams;
use App\Services\PagibigRangeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Pag-IBIG contribution range resource.
 */
class PagibigRangeController extends Controller
{
    /** @var PagibigRangeService */
    protected $pagibigRangeService;

    public function __construct(PagibigRangeService $pagibigRangeService)
    {
        $this->pagibigRangeService = $pagibigRangeService;
    }

    /**
     * Display a listing of Pag-IBIG ranges.
     */
    public function index(Request $request): View
    {
        $pagibigRanges = $this->pagibigRangeService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('pagibig-ranges.index', compact('pagibigRanges'));
    }

    /**
     * Show the form for creating a new Pag-IBIG range.
     */
    public function create(): View
    {
        return view('pagibig-ranges.create');
    }

    /**
     * Store a newly created Pag-IBIG range.
     */
    public function store(StorePagibigRangeRequest $request): RedirectResponse
    {
        $this->pagibigRangeService->create($request->validated());

        return redirect()->route('pagibig-ranges.index')->with('success', 'Pag-IBIG range created successfully.');
    }

    /**
     * Show the form for editing the specified Pag-IBIG range.
     */
    public function edit(PagibigContributionRange $pagibig_range): View
    {
        return view('pagibig-ranges.edit', ['pagibigRange' => $pagibig_range]);
    }

    /**
     * Update the specified Pag-IBIG range.
     */
    public function update(UpdatePagibigRangeRequest $request, PagibigContributionRange $pagibig_range): RedirectResponse
    {
        $this->pagibigRangeService->update($pagibig_range, $request->validated());

        return redirect()->route('pagibig-ranges.index')->with('success', 'Pag-IBIG range updated successfully.');
    }

    /**
     * Remove the specified Pag-IBIG range.
     */
    public function destroy(PagibigContributionRange $pagibig_range): RedirectResponse
    {
        $this->pagibigRangeService->delete($pagibig_range);

        return redirect()->route('pagibig-ranges.index')->with('success', 'Pag-IBIG range deleted successfully.');
    }
}
