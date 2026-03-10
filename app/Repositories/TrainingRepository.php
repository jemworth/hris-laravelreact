<?php

namespace App\Repositories;

use App\Models\Training;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for Training data access.
 */
class TrainingRepository
{
    /**
     * Paginate trainings with optional search.
     *
     * @return LengthAwarePaginator<int, Training>
     */
    public const SORTABLE = ['title', 'start_date', 'end_date', 'provider', 'type', 'status', 'created_at'];

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = Training::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('provider', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'start_date', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Create a new training.
     */
    public function create(array $data): Training
    {
        return Training::create($data);
    }

    /**
     * Update a training.
     */
    public function update(Training $training, array $data): Training
    {
        $training->update($data);

        return $training->fresh();
    }

    /**
     * Delete a training.
     */
    public function delete(Training $training): bool
    {
        return $training->delete();
    }

    /**
     * Find training by ID with employees.
     */
    public function findWithEmployees(int $id): ?Training
    {
        return Training::with(['employeeTrainings.employee'])->find($id);
    }

    /**
     * Get all employees for dropdown.
     *
     * @return Collection<int, \App\Models\Employee>
     */
    public function getEmployeesForDropdown(): Collection
    {
        return \App\Models\Employee::where('employment_status', 'Active')
            ->orderBy('first_name')
            ->get();
    }
}
