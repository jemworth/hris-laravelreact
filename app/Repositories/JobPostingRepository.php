<?php

namespace App\Repositories;

use App\Helpers\SortHelper;
use App\Models\JobPosting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Repository for JobPosting data access.
 */
class JobPostingRepository
{
    public const SORTABLE = ['title', 'posted_at', 'status', 'closing_date', 'created_at'];

    /**
     * Get paginated job postings.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<JobPosting>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = JobPosting::with(['department', 'position']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'posted_at', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Find job posting by ID.
     */
    public function find(int $id): ?JobPosting
    {
        return JobPosting::with(['department', 'position', 'applicants'])->find($id);
    }

    /**
     * Create a new job posting record.
     */
    public function create(array $data): JobPosting
    {
        return JobPosting::create($data);
    }

    /**
     * Update a job posting record.
     */
    public function update(JobPosting $jobPosting, array $data): JobPosting
    {
        $jobPosting->update($data);

        return $jobPosting->fresh();
    }

    /**
     * Delete a job posting record.
     */
    public function delete(JobPosting $jobPosting): bool
    {
        return $jobPosting->delete();
    }
}
