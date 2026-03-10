<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Repository for ChartOfAccount data access.
 */
class ChartOfAccountRepository
{
    public const SORTABLE = ['code', 'name', 'type', 'created_at'];

    /**
     * Get paginated chart of accounts.
     *
     * @return LengthAwarePaginator<ChartOfAccount>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = ChartOfAccount::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'code', 'asc');

        return $query->paginate($perPage);
    }

    /**
     * Get all accounts for dropdowns.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, ChartOfAccount>
     */
    public function all(): \Illuminate\Database\Eloquent\Collection
    {
        return ChartOfAccount::orderBy('code')->get();
    }
}
