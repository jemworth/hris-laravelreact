<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobPostingRequest;
use App\Http\Requests\UpdateJobPostingRequest;
use App\Models\JobPosting;
use App\Services\DepartmentService;
use App\Services\JobPostingService;
use App\Services\PositionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for JobPosting resource.
 */
class JobPostingController extends Controller
{
    /** @var JobPostingService */
    protected $jobPostingService;

    /** @var DepartmentService */
    protected $departmentService;

    /** @var PositionService */
    protected $positionService;

    public function __construct(
        JobPostingService $jobPostingService,
        DepartmentService $departmentService,
        PositionService $positionService
    ) {
        $this->jobPostingService = $jobPostingService;
        $this->departmentService = $departmentService;
        $this->positionService = $positionService;
    }

    /**
     * Display a listing of job postings.
     */
    public function index(Request $request): View
    {
        $jobPostings = $this->jobPostingService->paginate(
            \App\Helpers\ListParams::perPage($request),
            $request->get('search'),
            \App\Helpers\ListParams::sortBy($request),
            \App\Helpers\ListParams::sortOrder($request)
        );

        return view('job-postings.index', compact('jobPostings'));
    }

    /**
     * Show the form for creating a new job posting.
     */
    public function create(): View
    {
        $departments = $this->departmentService->all();
        $positions = $this->positionService->all();

        return view('job-postings.create', compact('departments', 'positions'));
    }

    /**
     * Store a newly created job posting.
     */
    public function store(StoreJobPostingRequest $request): RedirectResponse
    {
        $this->jobPostingService->create($request->validated());

        return redirect()->route('job-postings.index')->with('success', 'Job posting created successfully.');
    }

    /**
     * Display the specified job posting.
     */
    public function show(JobPosting $job_posting): View
    {
        $job_posting->load(['department', 'position', 'applicants']);

        return view('job-postings.show', ['jobPosting' => $job_posting]);
    }

    /**
     * Show the form for editing the specified job posting.
     */
    public function edit(JobPosting $job_posting): View
    {
        $departments = $this->departmentService->all();
        $positions = $this->positionService->all();

        return view('job-postings.edit', [
            'jobPosting' => $job_posting,
            'departments' => $departments,
            'positions' => $positions,
        ]);
    }

    /**
     * Update the specified job posting.
     */
    public function update(UpdateJobPostingRequest $request, JobPosting $job_posting): RedirectResponse
    {
        $this->jobPostingService->update($job_posting, $request->validated());

        return redirect()->route('job-postings.index')->with('success', 'Job posting updated successfully.');
    }

    /**
     * Remove the specified job posting.
     */
    public function destroy(JobPosting $job_posting): RedirectResponse
    {
        $this->jobPostingService->delete($job_posting);

        return redirect()->route('job-postings.index')->with('success', 'Job posting deleted successfully.');
    }
}
