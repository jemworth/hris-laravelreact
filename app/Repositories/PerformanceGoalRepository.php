<?php

namespace App\Repositories;

use App\Models\PerformanceGoal;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for PerformanceGoal data access.
 */
class PerformanceGoalRepository
{
    /**
     * Get paginated performance goals.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<PerformanceGoal>
     */
    public const SORTABLE = ['title', 'target_date', 'status', 'created_at'];

    public function paginate(int $perPage = 10, ?int $employeeId = null, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = PerformanceGoal::with('employee');

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($eq) use ($search) {
                        $eq->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('employee_id', 'like', "%{$search}%");
                    });
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'target_date', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Find performance goal by ID.
     */
    public function find(int $id): ?PerformanceGoal
    {
        return PerformanceGoal::with('employee')->find($id);
    }

    /**
     * Create a new performance goal record.
     */
    public function create(array $data): PerformanceGoal
    {
        return PerformanceGoal::create($data);
    }

    /**
     * Update a performance goal record.
     */
    public function update(PerformanceGoal $goal, array $data): PerformanceGoal
    {
        $goal->update($data);

        return $goal->fresh();
    }

    /**
     * Delete a performance goal record.
     */
    public function delete(PerformanceGoal $goal): bool
    {
        return $goal->delete();
    }
}
