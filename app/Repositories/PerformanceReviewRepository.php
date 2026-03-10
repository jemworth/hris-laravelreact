<?php

namespace App\Repositories;

use App\Models\PerformanceReview;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for PerformanceReview data access.
 */
class PerformanceReviewRepository
{
    /**
     * Get paginated performance reviews.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<PerformanceReview>
     */
    public const SORTABLE = ['review_date', 'overall_rating', 'created_at'];

    public function paginate(int $perPage = 10, ?int $employeeId = null, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = PerformanceReview::with(['employee', 'reviewer', 'kpis']);

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('review_period', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($eq) use ($search) {
                        $eq->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('employee_id', 'like', "%{$search}%");
                    });
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'review_date', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Find performance review by ID.
     */
    public function find(int $id): ?PerformanceReview
    {
        return PerformanceReview::with(['employee', 'reviewer', 'kpis'])->find($id);
    }

    /**
     * Create a new performance review record.
     */
    public function create(array $data): PerformanceReview
    {
        return PerformanceReview::create($data);
    }

    /**
     * Update a performance review record.
     */
    public function update(PerformanceReview $review, array $data): PerformanceReview
    {
        $review->update($data);

        return $review->fresh();
    }

    /**
     * Delete a performance review record.
     */
    public function delete(PerformanceReview $review): bool
    {
        return $review->delete();
    }
}
