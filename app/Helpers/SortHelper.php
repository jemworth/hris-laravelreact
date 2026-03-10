<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder;

/**
 * Helper for applying sort to query builders.
 */
class SortHelper
{
    /**
     * Apply sort to query if column is allowed.
     *
     * @param  Builder  $query
     * @param  string|null  $sortBy
     * @param  string|null  $sortOrder
     * @param  array  $allowedColumns
     * @param  string  $defaultColumn
     * @param  string  $defaultOrder
     * @return Builder
     */
    public static function applySort(Builder $query, ?string $sortBy, ?string $sortOrder, array $allowedColumns, string $defaultColumn, string $defaultOrder = 'asc'): Builder
    {
        $order = in_array(strtolower($sortOrder ?? ''), ['asc', 'desc']) ? strtolower($sortOrder) : $defaultOrder;
        $column = $sortBy && in_array($sortBy, $allowedColumns) ? $sortBy : $defaultColumn;

        return $query->orderBy($column, $order);
    }
}
