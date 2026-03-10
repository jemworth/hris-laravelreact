<?php

namespace App\Services;

use App\Models\JobPosting;
use App\Repositories\JobPostingRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Service for JobPosting business logic.
 */
class JobPostingService
{
    /** @var JobPostingRepository */
    protected $repository;

    public function __construct(JobPostingRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get paginated job postings.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<JobPosting>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find job posting by ID.
     */
    public function find(int $id): ?JobPosting
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new job posting with business rules applied.
     */
    public function create(array $data): JobPosting
    {
        return $this->repository->create($data);
    }

    /**
     * Update a job posting with business rules applied.
     */
    public function update(JobPosting $jobPosting, array $data): JobPosting
    {
        return $this->repository->update($jobPosting, $data);
    }

    /**
     * Delete a job posting.
     */
    public function delete(JobPosting $jobPosting): bool
    {
        return $this->repository->delete($jobPosting);
    }
}
