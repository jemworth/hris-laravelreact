<?php

namespace App\Services;

use App\Models\Announcement;
use App\Repositories\AnnouncementRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Service for Announcement business logic.
 */
class AnnouncementService
{
    /** @var AnnouncementRepository */
    protected $repository;

    public function __construct(AnnouncementRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get paginated announcements.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<Announcement>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find announcement by ID.
     */
    public function find(int $id): ?Announcement
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new announcement with business rules applied.
     */
    public function create(array $data): Announcement
    {
        return $this->repository->create($data);
    }

    /**
     * Update an announcement with business rules applied.
     */
    public function update(Announcement $announcement, array $data): Announcement
    {
        return $this->repository->update($announcement, $data);
    }

    /**
     * Delete an announcement.
     */
    public function delete(Announcement $announcement): bool
    {
        return $this->repository->delete($announcement);
    }
}
