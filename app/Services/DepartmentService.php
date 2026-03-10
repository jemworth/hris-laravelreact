<?php

namespace App\Services;

use App\Models\Department;
use App\Repositories\DepartmentRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for Department business logic.
 */
class DepartmentService
{
    /** @var DepartmentRepository */
    protected $repository;

    public function __construct(DepartmentRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all departments.
     *
     * @return Collection<int, Department>
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get paginated departments.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find department by ID.
     */
    public function find(int $id): ?Department
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new department with business rules applied.
     */
    public function create(array $data): Department
    {
        return $this->repository->create($data);
    }

    /**
     * Update a department with business rules applied.
     */
    public function update(Department $department, array $data): Department
    {
        return $this->repository->update($department, $data);
    }

    /**
     * Delete a department.
     */
    public function delete(Department $department): bool
    {
        return $this->repository->delete($department);
    }
}
