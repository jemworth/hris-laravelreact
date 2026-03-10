<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePerformanceReviewRequest;
use App\Http\Requests\UpdatePerformanceReviewRequest;
use App\Models\PerformanceReview;
use App\Services\EmployeeService;
use App\Services\PerformanceReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for PerformanceReview resource.
 */
class PerformanceReviewController extends Controller
{
    /** @var PerformanceReviewService */
    protected $performanceReviewService;

    /** @var EmployeeService */
    protected $employeeService;

    public function __construct(PerformanceReviewService $performanceReviewService, EmployeeService $employeeService)
    {
        $this->performanceReviewService = $performanceReviewService;
        $this->employeeService = $employeeService;
    }

    public function index(Request $request): View
    {
        $performanceReviews = $this->performanceReviewService->paginate(
            \App\Helpers\ListParams::perPage($request),
            $request->get('employee_id') ? (int) $request->get('employee_id') : null,
            $request->get('search'),
            \App\Helpers\ListParams::sortBy($request),
            \App\Helpers\ListParams::sortOrder($request)
        );

        return view('performance-reviews.index', compact('performanceReviews'));
    }

    public function create(): View
    {
        $employees = $this->employeeService->all();

        return view('performance-reviews.create', compact('employees'));
    }

    public function store(StorePerformanceReviewRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['kpis'] = $data['kpis'] ?? [];

        $this->performanceReviewService->create($data);

        return redirect()->route('performance-reviews.index')->with('success', 'Performance review created.');
    }

    public function show(PerformanceReview $performance_review): View
    {
        $performance_review->load(['employee', 'reviewer', 'kpis']);

        return view('performance-reviews.show', ['performanceReview' => $performance_review]);
    }

    public function edit(PerformanceReview $performance_review): View
    {
        $employees = $this->employeeService->all();
        $performance_review->load('kpis');

        return view('performance-reviews.edit', ['performanceReview' => $performance_review, 'employees' => $employees]);
    }

    public function update(UpdatePerformanceReviewRequest $request, PerformanceReview $performance_review): RedirectResponse
    {
        $data = $request->validated();
        $data['kpis'] = $data['kpis'] ?? [];

        $this->performanceReviewService->update($performance_review, $data);

        return redirect()->route('performance-reviews.index')->with('success', 'Performance review updated.');
    }

    public function destroy(PerformanceReview $performance_review): RedirectResponse
    {
        $this->performanceReviewService->delete($performance_review);

        return redirect()->route('performance-reviews.index')->with('success', 'Performance review deleted.');
    }
}
