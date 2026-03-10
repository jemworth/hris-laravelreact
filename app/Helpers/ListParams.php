<?php

namespace App\Helpers;

use Illuminate\Http\Request;

/**
 * Helper for extracting list parameters (per_page, sort_by, sort_order) from request.
 */
class ListParams
{
    /**
     * Get per_page from request, validated against allowed options.
     */
    public static function perPage(Request $request): int
    {
        $options = config('hris.per_page_options', [10, 25, 50, 100]);
        $default = config('hris.per_page', 10);
        $value = (int) $request->get('per_page', $default);

        return in_array($value, $options) ? $value : $default;
    }

    /**
     * Get sort_by from request.
     */
    public static function sortBy(Request $request): ?string
    {
        $v = $request->get('sort_by');

        return is_string($v) && $v !== '' ? $v : null;
    }

    /**
     * Get sort_order from request (asc or desc).
     */
    public static function sortOrder(Request $request): ?string
    {
        $v = strtolower($request->get('sort_order', ''));

        return in_array($v, ['asc', 'desc']) ? $v : null;
    }

    /**
     * Get query string for pagination/links preserving current params.
     */
    public static function queryForSort(string $column, ?string $currentSortBy, ?string $currentSortOrder): string
    {
        $order = ($currentSortBy === $column && $currentSortOrder === 'asc') ? 'desc' : 'asc';

        return http_build_query(array_merge(request()->query(), ['sort_by' => $column, 'sort_order' => $order]));
    }
}
