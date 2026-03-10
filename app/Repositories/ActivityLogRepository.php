<?php

namespace App\Repositories;

use App\Helpers\SortHelper;
use App\Models\ActivityLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for ActivityLog data access.
 */
class ActivityLogRepository
{
    public const SORTABLE = ['created_at', 'model_type', 'action'];

    public function paginate(int $perPage = 10, ?string $modelType = null, ?int $userId = null, ?string $action = null, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = ActivityLog::with('user');
        SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'created_at', 'desc');

        if ($modelType) {
            $query->where('model_type', 'like', '%\\' . $modelType);
        }
        if ($userId) {
            $query->where('user_id', $userId);
        }
        if ($action) {
            $query->where('action', $action);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('model_type', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('model_id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        return $query->paginate($perPage);
    }

    public function getRecent(int $limit = 100): Collection
    {
        return ActivityLog::with('user')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }
}
