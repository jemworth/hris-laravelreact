<?php

namespace App\Services;

use App\Models\Position;
use App\Repositories\PositionRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for Position business logic.
 */
class PositionService
{
    /** @var PositionRepository */
    protected $repository;

    public function __construct(PositionRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all positions.
     *
     * @return Collection<int, Position>
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get paginated positions.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find position by ID.
     */
    public function find(int $id): ?Position
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new position with business rules applied.
     */
    public function create(array $data): Position
    {
        return $this->repository->create($data);
    }

    /**
     * Update a position with business rules applied.
     */
    public function update(Position $position, array $data): Position
    {
        return $this->repository->update($position, $data);
    }

    /**
     * Delete a position.
     */
    public function delete(Position $position): bool
    {
        return $this->repository->delete($position);
    }
}
