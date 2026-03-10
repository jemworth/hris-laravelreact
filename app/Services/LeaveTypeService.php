<?php

namespace App\Services;

use App\Models\LeaveType;
use App\Repositories\LeaveTypeRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for LeaveType business logic.
 */
class LeaveTypeService
{
    /** @var LeaveTypeRepository */
    protected $repository;

    public function __construct(LeaveTypeRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all leave types.
     *
     * @return Collection<int, LeaveType>
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get paginated leave types.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find leave type by ID.
     */
    public function find(int $id): ?LeaveType
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new leave type with business rules applied.
     */
    public function create(array $data): LeaveType
    {
        return $this->repository->create($data);
    }

    /**
     * Update a leave type with business rules applied.
     */
    public function update(LeaveType $leaveType, array $data): LeaveType
    {
        return $this->repository->update($leaveType, $data);
    }

    /**
     * Delete a leave type.
     */
    public function delete(LeaveType $leaveType): bool
    {
        return $this->repository->delete($leaveType);
    }
}
