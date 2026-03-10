<?php

namespace App\Repositories;

use App\Models\SssContributionRange;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for SSS contribution range data access.
 */
class SssRangeRepository
{
    /**
     * Get all SSS ranges.
     *
     * @return Collection<int, SssContributionRange>
     */
    public function all(): Collection
    {
        return SssContributionRange::orderBy('sort_order')->orderBy('salary_min')->get();
    }

    /**
     * Get paginated SSS ranges.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public const SORTABLE = ['sort_order', 'salary_min', 'salary_max', 'employee_contribution', 'employer_contribution', 'total_contribution'];

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        $query = SssContributionRange::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('salary_min', 'like', "%{$search}%")
                    ->orWhere('salary_max', 'like', "%{$search}%")
                    ->orWhere('employee_contribution', 'like', "%{$search}%")
                    ->orWhere('employer_contribution', 'like', "%{$search}%");
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'sort_order', 'asc');
        $query->orderBy('salary_min', 'asc');

        return $query->paginate($perPage);
    }

    /**
     * Find SSS range by ID.
     */
    public function find(int $id): ?SssContributionRange
    {
        return SssContributionRange::find($id);
    }

    /**
     * Create a new SSS range record.
     */
    public function create(array $data): SssContributionRange
    {
        return SssContributionRange::create($data);
    }

    /**
     * Update an SSS range record.
     */
    public function update(SssContributionRange $sssRange, array $data): SssContributionRange
    {
        $sssRange->update($data);

        return $sssRange->fresh();
    }

    /**
     * Delete an SSS range record.
     */
    public function delete(SssContributionRange $sssRange): bool
    {
        return $sssRange->delete();
    }
}
