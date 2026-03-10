<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOfferLetterRequest;
use App\Http\Requests\UpdateOfferLetterRequest;
use App\Models\Applicant;
use App\Models\OfferLetter;
use App\Services\OfferLetterService;
use App\Services\PositionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Controller for OfferLetter resource (nested under applicants).
 */
class OfferLetterController extends Controller
{
    /** @var OfferLetterService */
    protected $offerLetterService;

    /** @var PositionService */
    protected $positionService;

    public function __construct(OfferLetterService $offerLetterService, PositionService $positionService)
    {
        $this->offerLetterService = $offerLetterService;
        $this->positionService = $positionService;
    }

    /**
     * Display offer letters for an applicant.
     */
    public function index(Applicant $applicant): View
    {
        $offerLetters = $this->offerLetterService->getByApplicant($applicant->id);

        return view('offer-letters.index', compact('applicant', 'offerLetters'));
    }

    /**
     * Show the form for creating an offer letter.
     */
    public function create(Applicant $applicant): View
    {
        $positions = $this->positionService->all();
        $jobPosting = $applicant->jobPosting;

        return view('offer-letters.create', compact('applicant', 'positions', 'jobPosting'));
    }

    /**
     * Store a newly created offer letter.
     */
    public function store(StoreOfferLetterRequest $request, Applicant $applicant): RedirectResponse
    {
        $data = $request->validated();
        $data['applicant_id'] = $applicant->id;

        $this->offerLetterService->create($data);

        return redirect()
            ->route('applicants.offer-letters.index', $applicant)
            ->with('success', 'Offer letter created successfully.');
    }

    /**
     * Show the form for editing an offer letter.
     */
    public function edit(Applicant $applicant, OfferLetter $offerLetter): View
    {
        if ($offerLetter->applicant_id !== $applicant->id) {
            abort(404);
        }

        $positions = $this->positionService->all();

        return view('offer-letters.edit', compact('applicant', 'offerLetter', 'positions'));
    }

    /**
     * Update the specified offer letter.
     */
    public function update(UpdateOfferLetterRequest $request, Applicant $applicant, OfferLetter $offerLetter): RedirectResponse
    {
        if ($offerLetter->applicant_id !== $applicant->id) {
            abort(404);
        }

        $this->offerLetterService->update($offerLetter, $request->validated());

        return redirect()
            ->route('applicants.offer-letters.index', $applicant)
            ->with('success', 'Offer letter updated successfully.');
    }

    /**
     * Mark offer letter as sent.
     */
    public function markSent(Applicant $applicant, OfferLetter $offerLetter): RedirectResponse
    {
        if ($offerLetter->applicant_id !== $applicant->id) {
            abort(404);
        }

        $this->offerLetterService->markSent($offerLetter);

        return redirect()
            ->route('applicants.offer-letters.index', $applicant)
            ->with('success', 'Offer letter marked as sent.');
    }

    /**
     * Remove the specified offer letter.
     */
    public function destroy(Applicant $applicant, OfferLetter $offerLetter): RedirectResponse
    {
        if ($offerLetter->applicant_id !== $applicant->id) {
            abort(404);
        }

        $this->offerLetterService->delete($offerLetter);

        return redirect()
            ->route('applicants.offer-letters.index', $applicant)
            ->with('success', 'Offer letter deleted successfully.');
    }
}
