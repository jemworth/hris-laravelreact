<?php

namespace App\Http\Controllers;

use App\Http\Requests\HireApplicantRequest;
use App\Http\Requests\StoreApplicantRequest;
use App\Http\Requests\UpdateApplicantRequest;
use App\Models\Applicant;
use App\Services\ApplicantService;
use App\Services\DepartmentService;
use App\Services\JobPostingService;
use App\Services\PositionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Applicant resource.
 */
class ApplicantController extends Controller
{
    /** @var ApplicantService */
    protected $applicantService;

    /** @var JobPostingService */
    protected $jobPostingService;

    /** @var PositionService */
    protected $positionService;

    /** @var DepartmentService */
    protected $departmentService;

    public function __construct(
        ApplicantService $applicantService,
        JobPostingService $jobPostingService,
        PositionService $positionService,
        DepartmentService $departmentService
    ) {
        $this->applicantService = $applicantService;
        $this->jobPostingService = $jobPostingService;
        $this->positionService = $positionService;
        $this->departmentService = $departmentService;
    }

    /**
     * Show the form for creating a new applicant.
     */
    public function create(Request $request): View
    {
        $jobPostings = $this->jobPostingService->paginate(100)->items();
        $selectedJobPostingId = $request->get('job_posting_id');

        return view('applicants.create', [
            'jobPostings' => $jobPostings,
            'selectedJobPostingId' => $selectedJobPostingId,
        ]);
    }

    /**
     * Store a newly created applicant.
     */
    public function store(StoreApplicantRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['applied_at'])) {
            $data['applied_at'] = now()->toDateString();
        }
        $this->applicantService->create($data);

        $redirect = !empty($data['job_posting_id'])
            ? route('job-postings.show', $data['job_posting_id'])
            : route('job-postings.index');

        return redirect($redirect)->with('success', 'Applicant created successfully.');
    }

    /**
     * Display the specified applicant.
     */
    public function show(Applicant $applicant): View
    {
        $applicant->load('jobPosting');

        return view('applicants.show', compact('applicant'));
    }

    /**
     * Show the form for editing the specified applicant.
     */
    public function edit(Applicant $applicant): View
    {
        $applicant->load('jobPosting');
        $jobPostings = $this->jobPostingService->paginate(100)->items();

        return view('applicants.edit', [
            'applicant' => $applicant,
            'jobPostings' => $jobPostings,
        ]);
    }

    /**
     * Update the specified applicant.
     */
    public function update(UpdateApplicantRequest $request, Applicant $applicant): RedirectResponse
    {
        $this->applicantService->update($applicant, $request->validated());

        return redirect()->route('applicants.show', $applicant)->with('success', 'Applicant updated successfully.');
    }

    /**
     * Remove the specified applicant.
     */
    public function destroy(Applicant $applicant): RedirectResponse
    {
        $jobPostingId = $applicant->job_posting_id;
        $this->applicantService->delete($applicant);

        $redirect = $jobPostingId
            ? route('job-postings.show', $jobPostingId)
            : route('job-postings.index');

        return redirect($redirect)->with('success', 'Applicant deleted successfully.');
    }

    /**
     * Show the form for hiring an applicant.
     */
    public function hireForm(Applicant $applicant): View
    {
        $applicant->load('jobPosting');
        $positions = $this->positionService->all();
        $departments = $this->departmentService->all();

        return view('applicants.hire', compact('applicant', 'positions', 'departments'));
    }

    /**
     * Hire an applicant (create employee + onboarding tasks).
     */
    public function hire(HireApplicantRequest $request, Applicant $applicant): RedirectResponse
    {
        $employee = $this->applicantService->hireApplicant($applicant, $request->validated());

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Applicant hired successfully. Employee created with onboarding tasks.');
    }
}
