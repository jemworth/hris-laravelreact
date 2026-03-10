<?php

namespace App\Repositories;

use App\Helpers\SortHelper;
use App\Models\Applicant;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for Applicant data access.
 */
class ApplicantRepository
{
    public const SORTABLE = ['first_name', 'last_name', 'email', 'applied_at', 'status', 'created_at'];

    /**
     * Get paginated applicants.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<Applicant>
     */
    public function paginate(int $perPage = 10, ?int $jobPostingId = null, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = Applicant::with('jobPosting');

        if ($jobPostingId) {
            $query->where('job_posting_id', $jobPostingId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'applied_at', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Find applicant by ID.
     */
    public function find(int $id): ?Applicant
    {
        return Applicant::with('jobPosting')->find($id);
    }

    /**
     * Create a new applicant record.
     */
    public function create(array $data): Applicant
    {
        return Applicant::create($data);
    }

    /**
     * Update an applicant record.
     */
    public function update(Applicant $applicant, array $data): Applicant
    {
        $applicant->update($data);

        return $applicant->fresh();
    }

    /**
     * Delete an applicant record.
     */
    public function delete(Applicant $applicant): bool
    {
        return $applicant->delete();
    }
}
