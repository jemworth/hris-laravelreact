<?php

namespace App\Services;

use App\Models\PagibigContributionRange;
use App\Repositories\PagibigRangeRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for Pag-IBIG contribution range business logic.
 */
class PagibigRangeService
{
    /** @var PagibigRangeRepository */
    protected $repository;

    public function __construct(PagibigRangeRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all Pag-IBIG ranges.
     *
     * @return Collection<int, PagibigContributionRange>
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get paginated Pag-IBIG ranges.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find Pag-IBIG range by ID.
     */
    public function find(int $id): ?PagibigContributionRange
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new Pag-IBIG range with business rules applied.
     */
    public function create(array $data): PagibigContributionRange
    {
        return $this->repository->create($data);
    }

    /**
     * Update a Pag-IBIG range with business rules applied.
     */
    public function update(PagibigContributionRange $pagibigRange, array $data): PagibigContributionRange
    {
        return $this->repository->update($pagibigRange, $data);
    }

    /**
     * Delete a Pag-IBIG range.
     */
    public function delete(PagibigContributionRange $pagibigRange): bool
    {
        return $this->repository->delete($pagibigRange);
    }
}
