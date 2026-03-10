<?php

namespace App\Services;

use App\Models\Asset;
use App\Repositories\AssetRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Service for Asset business logic.
 */
class AssetService
{
    /** @var AssetRepository */
    protected $repository;

    public function __construct(AssetRepository $repository)
    {
        $this->repository = $repository;
    }

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    public function create(array $data): Asset
    {
        return $this->repository->create($data);
    }

    public function update(Asset $asset, array $data): Asset
    {
        return $this->repository->update($asset, $data);
    }

    public function delete(Asset $asset): bool
    {
        return $this->repository->delete($asset);
    }

    public function assignToEmployee(Asset $asset, ?int $employeeId): Asset
    {
        return $this->repository->update($asset, [
            'assigned_employee_id' => $employeeId,
            'status' => $employeeId ? 'assigned' : 'available',
        ]);
    }
}
