<?php

namespace App\Services;

use App\Models\PerformanceGoal;
use App\Repositories\PerformanceGoalRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Service for PerformanceGoal business logic.
 */
class PerformanceGoalService
{
    /** @var PerformanceGoalRepository */
    protected $repository;

    public function __construct(PerformanceGoalRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get paginated performance goals.
     */
    public function paginate(int $perPage = 10, ?int $employeeId = null, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $employeeId, $search, $sortBy, $sortOrder);
    }

    /**
     * Find performance goal by ID.
     */
    public function find(int $id): ?PerformanceGoal
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new performance goal.
     */
    public function create(array $data): PerformanceGoal
    {
        return $this->repository->create($data);
    }

    /**
     * Update a performance goal.
     */
    public function update(PerformanceGoal $goal, array $data): PerformanceGoal
    {
        return $this->repository->update($goal, $data);
    }

    /**
     * Delete a performance goal.
     */
    public function delete(PerformanceGoal $goal): bool
    {
        return $this->repository->delete($goal);
    }
}
