<?php

namespace App\Services;

use App\Models\SssContributionRange;
use App\Repositories\SssRangeRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for SSS contribution range business logic.
 */
class SssRangeService
{
    /** @var SssRangeRepository */
    protected $repository;

    public function __construct(SssRangeRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all SSS ranges.
     *
     * @return Collection<int, SssContributionRange>
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get paginated SSS ranges.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find SSS range by ID.
     */
    public function find(int $id): ?SssContributionRange
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new SSS range with business rules applied.
     */
    public function create(array $data): SssContributionRange
    {
        return $this->repository->create($data);
    }

    /**
     * Update an SSS range with business rules applied.
     */
    public function update(SssContributionRange $sssRange, array $data): SssContributionRange
    {
        return $this->repository->update($sssRange, $data);
    }

    /**
     * Delete an SSS range.
     */
    public function delete(SssContributionRange $sssRange): bool
    {
        return $this->repository->delete($sssRange);
    }
}
