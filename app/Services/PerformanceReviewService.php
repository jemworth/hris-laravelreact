<?php

namespace App\Services;

use App\Models\PerformanceKpi;
use App\Models\PerformanceReview;
use App\Repositories\PerformanceReviewRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Service for PerformanceReview business logic.
 */
class PerformanceReviewService
{
    /** @var PerformanceReviewRepository */
    protected $repository;

    public function __construct(PerformanceReviewRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get paginated performance reviews.
     */
    public function paginate(int $perPage = 10, ?int $employeeId = null, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $employeeId, $search, $sortBy, $sortOrder);
    }

    /**
     * Find performance review by ID.
     */
    public function find(int $id): ?PerformanceReview
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new performance review with optional KPIs.
     */
    public function create(array $data): PerformanceReview
    {
        return DB::transaction(function () use ($data) {
            $kpis = $data['kpis'] ?? [];
            unset($data['kpis']);

            $review = $this->repository->create($data);

            foreach ($kpis as $kpi) {
                $review->kpis()->create($kpi);
            }

            return $review->fresh(['kpis']);
        });
    }

    /**
     * Update a performance review with optional KPIs.
     */
    public function update(PerformanceReview $review, array $data): PerformanceReview
    {
        return DB::transaction(function () use ($review, $data) {
            $kpis = $data['kpis'] ?? null;
            unset($data['kpis']);

            $this->repository->update($review, $data);

            if ($kpis !== null) {
                $review->kpis()->delete();
                foreach ($kpis as $kpi) {
                    $review->kpis()->create($kpi);
                }
            }

            return $review->fresh(['kpis']);
        });
    }

    /**
     * Delete a performance review.
     */
    public function delete(PerformanceReview $review): bool
    {
        return $this->repository->delete($review);
    }
}
