<?php

namespace App\Repositories;

use App\Helpers\SortHelper;
use App\Models\Department;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for Department data access.
 */
class DepartmentRepository
{
    public const SORTABLE = ['name', 'code', 'created_at'];

    /**
     * Get all departments.
     *
     * @return Collection<int, Department>
     */
    public function all(): Collection
    {
        return Department::orderBy('name')->get();
    }

    /**
     * Get paginated departments.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = Department::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'name', 'asc');

        return $query->paginate($perPage);
    }

    /**
     * Find department by ID.
     */
    public function find(int $id): ?Department
    {
        return Department::find($id);
    }

    /**
     * Create a new department record.
     */
    public function create(array $data): Department
    {
        return Department::create($data);
    }

    /**
     * Update a department record.
     */
    public function update(Department $department, array $data): Department
    {
        $department->update($data);

        return $department->fresh();
    }

    /**
     * Delete a department record.
     */
    public function delete(Department $department): bool
    {
        return $department->delete();
    }
}
