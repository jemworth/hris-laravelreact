<?php

namespace App\Repositories;

use App\Models\Holiday;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for Holiday data access.
 */
class HolidayRepository
{
    /**
     * Get all holidays.
     *
     * @return Collection<int, Holiday>
     */
    public function all(): Collection
    {
        return Holiday::orderBy('date')->get();
    }

    /**
     * Get paginated holidays.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public const SORTABLE = ['name', 'date', 'type', 'created_at'];

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        $query = Holiday::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'date', 'asc');

        return $query->paginate($perPage);
    }

    /**
     * Find holiday by ID.
     */
    public function find(int $id): ?Holiday
    {
        return Holiday::find($id);
    }

    /**
     * Create a new holiday record.
     */
    public function create(array $data): Holiday
    {
        return Holiday::create($data);
    }

    /**
     * Update a holiday record.
     */
    public function update(Holiday $holiday, array $data): Holiday
    {
        $holiday->update($data);

        return $holiday->fresh();
    }

    /**
     * Delete a holiday record.
     */
    public function delete(Holiday $holiday): bool
    {
        return $holiday->delete();
    }
}
