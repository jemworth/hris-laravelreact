<?php

namespace App\Repositories;

use App\Helpers\SortHelper;
use App\Models\Position;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for Position data access.
 */
class PositionRepository
{
    public const SORTABLE = ['name', 'code', 'created_at'];

    /**
     * Get all positions.
     *
     * @return Collection<int, Position>
     */
    public function all(): Collection
    {
        return Position::with('department')->orderBy('name')->get();
    }

    /**
     * Get paginated positions.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = Position::with('department');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'name', 'asc');

        return $query->paginate($perPage);
    }

    /**
     * Find position by ID.
     */
    public function find(int $id): ?Position
    {
        return Position::with('department')->find($id);
    }

    /**
     * Create a new position record.
     */
    public function create(array $data): Position
    {
        return Position::create($data);
    }

    /**
     * Update a position record.
     */
    public function update(Position $position, array $data): Position
    {
        $position->update($data);

        return $position->fresh();
    }

    /**
     * Delete a position record.
     */
    public function delete(Position $position): bool
    {
        return $position->delete();
    }
}
