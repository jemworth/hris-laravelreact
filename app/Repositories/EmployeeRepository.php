<?php

namespace App\Repositories;

use App\Helpers\SortHelper;
use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for Employee data access.
 */
class EmployeeRepository
{
    public const SORTABLE = ['employee_id', 'last_name', 'first_name', 'employment_status', 'date_hired', 'created_at'];

    /**
     * Get paginated employees.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<Employee>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = Employee::with(['department', 'position']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'last_name', 'asc');
        if (!$sortBy || $sortBy === 'last_name') {
            $query->orderBy('first_name', 'asc');
        }

        return $query->paginate($perPage);
    }

    /**
     * Get all employees.
     *
     * @return Collection<int, Employee>
     */
    public function all(): Collection
    {
        return Employee::with(['department', 'position'])->orderBy('last_name')->orderBy('first_name')->get();
    }

    /**
     * Find employee by ID.
     */
    public function find(int $id): ?Employee
    {
        return Employee::with(['department', 'position'])->find($id);
    }

    /**
     * Create a new employee record.
     */
    public function create(array $data): Employee
    {
        return Employee::create($data);
    }

    /**
     * Update an employee record.
     */
    public function update(Employee $employee, array $data): Employee
    {
        $employee->update($data);

        return $employee->fresh();
    }

    /**
     * Delete an employee record.
     */
    public function delete(Employee $employee): bool
    {
        return $employee->delete();
    }
}
