<?php

namespace App\Repositories;

use App\Models\LeaveType;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for LeaveType data access.
 */
class LeaveTypeRepository
{
    /**
     * Get all leave types.
     *
     * @return Collection<int, LeaveType>
     */
    public function all(): Collection
    {
        return LeaveType::orderBy('sort_order')->orderBy('name')->get();
    }

    /**
     * Get paginated leave types.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public const SORTABLE = ['sort_order', 'name', 'code', 'default_days_per_year', 'created_at'];

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        $query = LeaveType::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'sort_order', 'asc');
        $query->orderBy('name', 'asc');

        return $query->paginate($perPage);
    }

    /**
     * Find leave type by ID.
     */
    public function find(int $id): ?LeaveType
    {
        return LeaveType::find($id);
    }

    /**
     * Create a new leave type record.
     */
    public function create(array $data): LeaveType
    {
        return LeaveType::create($data);
    }

    /**
     * Update a leave type record.
     */
    public function update(LeaveType $leaveType, array $data): LeaveType
    {
        $leaveType->update($data);

        return $leaveType->fresh();
    }

    /**
     * Delete a leave type record.
     */
    public function delete(LeaveType $leaveType): bool
    {
        return $leaveType->delete();
    }
}
