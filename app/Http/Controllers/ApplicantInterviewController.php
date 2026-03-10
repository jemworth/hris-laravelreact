<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicantInterviewRequest;
use App\Http\Requests\UpdateApplicantInterviewRequest;
use App\Models\Applicant;
use App\Models\ApplicantInterview;
use App\Services\ApplicantInterviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Controller for ApplicantInterview resource (nested under applicants).
 */
class ApplicantInterviewController extends Controller
{
    /** @var ApplicantInterviewService */
    protected $interviewService;

    public function __construct(ApplicantInterviewService $interviewService)
    {
        $this->interviewService = $interviewService;
    }

    /**
     * Display interviews for an applicant.
     */
    public function index(Applicant $applicant): View
    {
        $interviews = $this->interviewService->getByApplicant($applicant->id);

        return view('applicant-interviews.index', compact('applicant', 'interviews'));
    }

    /**
     * Show the form for creating an interview.
     */
    public function create(Applicant $applicant): View
    {
        $users = \App\Models\User::orderBy('name')->get();

        return view('applicant-interviews.create', compact('applicant', 'users'));
    }

    /**
     * Store a newly created interview.
     */
    public function store(StoreApplicantInterviewRequest $request, Applicant $applicant): RedirectResponse
    {
        $data = $request->validated();
        $data['applicant_id'] = $applicant->id;
        $data['scheduled_at'] = $data['scheduled_at'] ?? now();

        $this->interviewService->create($data);

        return redirect()
            ->route('applicants.interviews.index', $applicant)
            ->with('success', 'Interview scheduled successfully.');
    }

    /**
     * Show the form for editing an interview.
     */
    public function edit(Applicant $applicant, ApplicantInterview $interview): View
    {
        if ($interview->applicant_id !== $applicant->id) {
            abort(404);
        }

        $users = \App\Models\User::orderBy('name')->get();

        return view('applicant-interviews.edit', compact('applicant', 'interview', 'users'));
    }

    /**
     * Update the specified interview.
     */
    public function update(UpdateApplicantInterviewRequest $request, Applicant $applicant, ApplicantInterview $interview): RedirectResponse
    {
        if ($interview->applicant_id !== $applicant->id) {
            abort(404);
        }

        $this->interviewService->update($interview, $request->validated());

        return redirect()
            ->route('applicants.interviews.index', $applicant)
            ->with('success', 'Interview updated successfully.');
    }

    /**
     * Remove the specified interview.
     */
    public function destroy(Applicant $applicant, ApplicantInterview $interview): RedirectResponse
    {
        if ($interview->applicant_id !== $applicant->id) {
            abort(404);
        }

        $this->interviewService->delete($interview);

        return redirect()
            ->route('applicants.interviews.index', $applicant)
            ->with('success', 'Interview deleted successfully.');
    }
}
