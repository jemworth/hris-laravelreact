<?php

namespace App\Services;

use App\Models\ApplicantInterview;
use App\Repositories\ApplicantInterviewRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for ApplicantInterview business logic.
 */
class ApplicantInterviewService
{
    /** @var ApplicantInterviewRepository */
    protected $repository;

    public function __construct(ApplicantInterviewRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getByApplicant(int $applicantId): Collection
    {
        return $this->repository->getByApplicant($applicantId);
    }

    public function create(array $data): ApplicantInterview
    {
        return $this->repository->create($data);
    }

    public function update(ApplicantInterview $interview, array $data): ApplicantInterview
    {
        return $this->repository->update($interview, $data);
    }

    public function delete(ApplicantInterview $interview): bool
    {
        return $this->repository->delete($interview);
    }
}
