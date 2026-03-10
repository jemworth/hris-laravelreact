<?php

namespace App\Repositories;

use App\Models\Announcement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Repository for Announcement data access.
 */
class AnnouncementRepository
{
    /**
     * Get paginated announcements.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<Announcement>
     */
    public const SORTABLE = ['title', 'publish_date', 'expiry_date', 'created_at'];

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = Announcement::with('createdBy');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'publish_date', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Find announcement by ID.
     */
    public function find(int $id): ?Announcement
    {
        return Announcement::with('createdBy')->find($id);
    }

    /**
     * Create a new announcement record.
     */
    public function create(array $data): Announcement
    {
        return Announcement::create($data);
    }

    /**
     * Update an announcement record.
     */
    public function update(Announcement $announcement, array $data): Announcement
    {
        $announcement->update($data);

        return $announcement->fresh();
    }

    /**
     * Delete an announcement record.
     */
    public function delete(Announcement $announcement): bool
    {
        return $announcement->delete();
    }
}
