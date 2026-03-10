<?php

namespace App\Repositories;

use App\Models\Shift;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for Shift data access.
 */
class ShiftRepository
{
    /**
     * Get all shifts.
     *
     * @return Collection<int, Shift>
     */
    public function all(): Collection
    {
        return Shift::orderBy('name')->get();
    }

    /**
     * Get paginated shifts.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public const SORTABLE = ['name', 'start_time', 'end_time', 'created_at'];

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        $query = Shift::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'name', 'asc');

        return $query->paginate($perPage);
    }

    /**
     * Find shift by ID.
     */
    public function find(int $id): ?Shift
    {
        return Shift::find($id);
    }

    /**
     * Create a new shift record.
     */
    public function create(array $data): Shift
    {
        return Shift::create($data);
    }

    /**
     * Update a shift record.
     */
    public function update(Shift $shift, array $data): Shift
    {
        $shift->update($data);

        return $shift->fresh();
    }

    /**
     * Delete a shift record.
     */
    public function delete(Shift $shift): bool
    {
        return $shift->delete();
    }
}
