<?php

namespace App\Repositories;

use App\Models\DeductionType;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for DeductionType data access.
 */
class DeductionTypeRepository
{
    /**
     * Get all deduction types.
     *
     * @return Collection<int, DeductionType>
     */
    public function all(): Collection
    {
        return DeductionType::orderBy('name')->get();
    }

    /**
     * Get paginated deduction types.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public const SORTABLE = ['name', 'code', 'amount', 'created_at'];

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        $query = DeductionType::query();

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
     * Find deduction type by ID.
     */
    public function find(int $id): ?DeductionType
    {
        return DeductionType::find($id);
    }

    /**
     * Create a new deduction type record.
     */
    public function create(array $data): DeductionType
    {
        return DeductionType::create($data);
    }

    /**
     * Update a deduction type record.
     */
    public function update(DeductionType $deductionType, array $data): DeductionType
    {
        $deductionType->update($data);

        return $deductionType->fresh();
    }

    /**
     * Delete a deduction type record.
     */
    public function delete(DeductionType $deductionType): bool
    {
        return $deductionType->delete();
    }
}
