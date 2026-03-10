<?php

namespace App\Repositories;

use App\Models\AllowanceType;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for AllowanceType data access.
 */
class AllowanceTypeRepository
{
    /**
     * Get all allowance types.
     *
     * @return Collection<int, AllowanceType>
     */
    public function all(): Collection
    {
        return AllowanceType::orderBy('name')->get();
    }

    /**
     * Get paginated allowance types.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public const SORTABLE = ['name', 'code', 'amount', 'created_at'];

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        $query = AllowanceType::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'name', 'asc');

        return $query->paginate($perPage);
    }

    /**
     * Find allowance type by ID.
     */
    public function find(int $id): ?AllowanceType
    {
        return AllowanceType::find($id);
    }

    /**
     * Create a new allowance type record.
     */
    public function create(array $data): AllowanceType
    {
        return AllowanceType::create($data);
    }

    /**
     * Update an allowance type record.
     */
    public function update(AllowanceType $allowanceType, array $data): AllowanceType
    {
        $allowanceType->update($data);

        return $allowanceType->fresh();
    }

    /**
     * Delete an allowance type record.
     */
    public function delete(AllowanceType $allowanceType): bool
    {
        return $allowanceType->delete();
    }
}
