<?php

namespace App\Services;

use App\Models\AllowanceType;
use App\Repositories\AllowanceTypeRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for AllowanceType business logic.
 */
class AllowanceTypeService
{
    /** @var AllowanceTypeRepository */
    protected $repository;

    public function __construct(AllowanceTypeRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all allowance types.
     *
     * @return Collection<int, AllowanceType>
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get paginated allowance types.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find allowance type by ID.
     */
    public function find(int $id): ?AllowanceType
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new allowance type with business rules applied.
     */
    public function create(array $data): AllowanceType
    {
        return $this->repository->create($data);
    }

    /**
     * Update an allowance type with business rules applied.
     */
    public function update(AllowanceType $allowanceType, array $data): AllowanceType
    {
        return $this->repository->update($allowanceType, $data);
    }

    /**
     * Delete an allowance type.
     */
    public function delete(AllowanceType $allowanceType): bool
    {
        return $this->repository->delete($allowanceType);
    }
}
