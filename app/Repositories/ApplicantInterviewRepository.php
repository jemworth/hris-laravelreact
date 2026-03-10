<?php

namespace App\Repositories;

use App\Models\ApplicantInterview;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for ApplicantInterview data access.
 */
class ApplicantInterviewRepository
{
    public function getByApplicant(int $applicantId): Collection
    {
        return ApplicantInterview::where('applicant_id', $applicantId)
            ->with('interviewer')
            ->orderBy('scheduled_at')
            ->get();
    }

    public function create(array $data): ApplicantInterview
    {
        return ApplicantInterview::create($data);
    }

    public function find(int $id): ?ApplicantInterview
    {
        return ApplicantInterview::with(['applicant', 'interviewer'])->find($id);
    }

    public function update(ApplicantInterview $interview, array $data): ApplicantInterview
    {
        $interview->update($data);

        return $interview->fresh();
    }

    public function delete(ApplicantInterview $interview): bool
    {
        return $interview->delete();
    }
}
