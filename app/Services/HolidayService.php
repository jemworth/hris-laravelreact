<?php

namespace App\Services;

use App\Models\Holiday;
use App\Repositories\HolidayRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for Holiday business logic.
 */
class HolidayService
{
    /** @var HolidayRepository */
    protected $repository;

    public function __construct(HolidayRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all holidays.
     *
     * @return Collection<int, Holiday>
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get paginated holidays.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find holiday by ID.
     */
    public function find(int $id): ?Holiday
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new holiday with business rules applied.
     */
    public function create(array $data): Holiday
    {
        return $this->repository->create($data);
    }

    /**
     * Update a holiday with business rules applied.
     */
    public function update(Holiday $holiday, array $data): Holiday
    {
        return $this->repository->update($holiday, $data);
    }

    /**
     * Delete a holiday.
     */
    public function delete(Holiday $holiday): bool
    {
        return $this->repository->delete($holiday);
    }
}
