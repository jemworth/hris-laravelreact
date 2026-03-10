<?php

namespace App\Services;

use App\Models\PhilhealthContributionRange;
use App\Repositories\PhilhealthRangeRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for PhilHealth contribution range business logic.
 */
class PhilhealthRangeService
{
    /** @var PhilhealthRangeRepository */
    protected $repository;

    public function __construct(PhilhealthRangeRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all PhilHealth ranges.
     *
     * @return Collection<int, PhilhealthContributionRange>
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get paginated PhilHealth ranges.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find PhilHealth range by ID.
     */
    public function find(int $id): ?PhilhealthContributionRange
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new PhilHealth range with business rules applied.
     */
    public function create(array $data): PhilhealthContributionRange
    {
        return $this->repository->create($data);
    }

    /**
     * Update a PhilHealth range with business rules applied.
     */
    public function update(PhilhealthContributionRange $philhealthRange, array $data): PhilhealthContributionRange
    {
        return $this->repository->update($philhealthRange, $data);
    }

    /**
     * Delete a PhilHealth range.
     */
    public function delete(PhilhealthContributionRange $philhealthRange): bool
    {
        return $this->repository->delete($philhealthRange);
    }
}
