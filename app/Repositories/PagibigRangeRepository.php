<?php

namespace App\Repositories;

use App\Models\PagibigContributionRange;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for Pag-IBIG contribution range data access.
 */
class PagibigRangeRepository
{
    /**
     * Get all Pag-IBIG ranges.
     *
     * @return Collection<int, PagibigContributionRange>
     */
    public function all(): Collection
    {
        return PagibigContributionRange::orderBy('sort_order')->orderBy('salary_min')->get();
    }

    /**
     * Get paginated Pag-IBIG ranges.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public const SORTABLE = ['sort_order', 'salary_min', 'salary_max', 'employee_contribution', 'total_contribution'];

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        $query = PagibigContributionRange::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('salary_min', 'like', "%{$search}%")
                    ->orWhere('salary_max', 'like', "%{$search}%")
                    ->orWhere('employee_contribution', 'like', "%{$search}%")
                    ->orWhere('total_contribution', 'like', "%{$search}%");
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'sort_order', 'asc');
        $query->orderBy('salary_min', 'asc');

        return $query->paginate($perPage);
    }

    /**
     * Find Pag-IBIG range by ID.
     */
    public function find(int $id): ?PagibigContributionRange
    {
        return PagibigContributionRange::find($id);
    }

    /**
     * Create a new Pag-IBIG range record.
     */
    public function create(array $data): PagibigContributionRange
    {
        return PagibigContributionRange::create($data);
    }

    /**
     * Update a Pag-IBIG range record.
     */
    public function update(PagibigContributionRange $pagibigRange, array $data): PagibigContributionRange
    {
        $pagibigRange->update($data);

        return $pagibigRange->fresh();
    }

    /**
     * Delete a Pag-IBIG range record.
     */
    public function delete(PagibigContributionRange $pagibigRange): bool
    {
        return $pagibigRange->delete();
    }
}
