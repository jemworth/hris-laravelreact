<?php

namespace App\Services;

use App\Models\DeductionType;
use App\Repositories\DeductionTypeRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for DeductionType business logic.
 */
class DeductionTypeService
{
    /** @var DeductionTypeRepository */
    protected $repository;

    public function __construct(DeductionTypeRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all deduction types.
     *
     * @return Collection<int, DeductionType>
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get paginated deduction types.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find deduction type by ID.
     */
    public function find(int $id): ?DeductionType
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new deduction type with business rules applied.
     */
    public function create(array $data): DeductionType
    {
        return $this->repository->create($data);
    }

    /**
     * Update a deduction type with business rules applied.
     */
    public function update(DeductionType $deductionType, array $data): DeductionType
    {
        return $this->repository->update($deductionType, $data);
    }

    /**
     * Delete a deduction type.
     */
    public function delete(DeductionType $deductionType): bool
    {
        return $this->repository->delete($deductionType);
    }
}
