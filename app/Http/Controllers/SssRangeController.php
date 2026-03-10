<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSssRangeRequest;
use App\Http\Requests\UpdateSssRangeRequest;
use App\Models\SssContributionRange;
use App\Services\SssRangeService;
use App\Helpers\ListParams;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for SSS contribution range resource.
 */
class SssRangeController extends Controller
{
    /** @var SssRangeService */
    protected $sssRangeService;

    public function __construct(SssRangeService $sssRangeService)
    {
        $this->sssRangeService = $sssRangeService;
    }

    /**
     * Display a listing of SSS ranges.
     */
    public function index(Request $request): View
    {
        $sssRanges = $this->sssRangeService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('sss-ranges.index', compact('sssRanges'));
    }

    /**
     * Show the form for creating a new SSS range.
     */
    public function create(): View
    {
        return view('sss-ranges.create');
    }

    /**
     * Store a newly created SSS range.
     */
    public function store(StoreSssRangeRequest $request): RedirectResponse
    {
        $this->sssRangeService->create($request->validated());

        return redirect()->route('sss-ranges.index')->with('success', 'SSS range created successfully.');
    }

    /**
     * Show the form for editing the specified SSS range.
     */
    public function edit(SssContributionRange $sss_range): View
    {
        return view('sss-ranges.edit', ['sssRange' => $sss_range]);
    }

    /**
     * Update the specified SSS range.
     */
    public function update(UpdateSssRangeRequest $request, SssContributionRange $sss_range): RedirectResponse
    {
        $this->sssRangeService->update($sss_range, $request->validated());

        return redirect()->route('sss-ranges.index')->with('success', 'SSS range updated successfully.');
    }

    /**
     * Remove the specified SSS range.
     */
    public function destroy(SssContributionRange $sss_range): RedirectResponse
    {
        $this->sssRangeService->delete($sss_range);

        return redirect()->route('sss-ranges.index')->with('success', 'SSS range deleted successfully.');
    }
}
