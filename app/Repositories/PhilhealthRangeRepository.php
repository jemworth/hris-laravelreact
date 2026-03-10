<?php

namespace App\Repositories;

use App\Models\PhilhealthContributionRange;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for PhilHealth contribution range data access.
 */
class PhilhealthRangeRepository
{
    /**
     * Get all PhilHealth ranges.
     *
     * @return Collection<int, PhilhealthContributionRange>
     */
    public function all(): Collection
    {
        return PhilhealthContributionRange::orderBy('sort_order')->orderBy('salary_min')->get();
    }

    /**
     * Get paginated PhilHealth ranges.
     *
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public const SORTABLE = ['sort_order', 'salary_min', 'salary_max', 'employee_contribution', 'total_contribution'];

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        $query = PhilhealthContributionRange::query();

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
     * Find PhilHealth range by ID.
     */
    public function find(int $id): ?PhilhealthContributionRange
    {
        return PhilhealthContributionRange::find($id);
    }

    /**
     * Create a new PhilHealth range record.
     */
    public function create(array $data): PhilhealthContributionRange
    {
        return PhilhealthContributionRange::create($data);
    }

    /**
     * Update a PhilHealth range record.
     */
    public function update(PhilhealthContributionRange $philhealthRange, array $data): PhilhealthContributionRange
    {
        $philhealthRange->update($data);

        return $philhealthRange->fresh();
    }

    /**
     * Delete a PhilHealth range record.
     */
    public function delete(PhilhealthContributionRange $philhealthRange): bool
    {
        return $philhealthRange->delete();
    }
}
