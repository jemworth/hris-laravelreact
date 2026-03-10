<?php

namespace App\Repositories;

use App\Helpers\SortHelper;
use App\Models\EmployeeLeave;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for EmployeeLeave data access.
 */
class EmployeeLeaveRepository
{
    public const SORTABLE = ['start_date', 'end_date', 'days', 'status', 'created_at'];

    /**
     * Get paginated employee leaves.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<EmployeeLeave>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = EmployeeLeave::with(['employee', 'leaveType', 'approvedBy']);

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'start_date', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Find employee leave by ID.
     */
    public function find(int $id): ?EmployeeLeave
    {
        return EmployeeLeave::with(['employee', 'leaveType', 'approvedBy'])->find($id);
    }

    /**
     * Create a new employee leave record.
     */
    public function create(array $data): EmployeeLeave
    {
        return EmployeeLeave::create($data);
    }

    /**
     * Update an employee leave record.
     */
    public function update(EmployeeLeave $employeeLeave, array $data): EmployeeLeave
    {
        $employeeLeave->update($data);

        return $employeeLeave->fresh();
    }

    /**
     * Delete an employee leave record.
     */
    public function delete(EmployeeLeave $employeeLeave): bool
    {
        return $employeeLeave->delete();
    }
}
