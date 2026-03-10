<?php

namespace App\Services;

use App\Models\Shift;
use App\Repositories\ShiftRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for Shift business logic.
 */
class ShiftService
{
    /** @var ShiftRepository */
    protected $repository;

    public function __construct(ShiftRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all shifts.
     *
     * @return Collection<int, Shift>
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get paginated shifts.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find shift by ID.
     */
    public function find(int $id): ?Shift
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new shift with business rules applied.
     */
    public function create(array $data): Shift
    {
        return $this->repository->create($data);
    }

    /**
     * Update a shift with business rules applied.
     */
    public function update(Shift $shift, array $data): Shift
    {
        return $this->repository->update($shift, $data);
    }

    /**
     * Delete a shift.
     */
    public function delete(Shift $shift): bool
    {
        return $this->repository->delete($shift);
    }
}
