<?php

namespace App\Services;

use App\Models\OfferLetter;
use App\Repositories\OfferLetterRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for OfferLetter business logic.
 */
class OfferLetterService
{
    /** @var OfferLetterRepository */
    protected $repository;

    public function __construct(OfferLetterRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getByApplicant(int $applicantId): Collection
    {
        return $this->repository->getByApplicant($applicantId);
    }

    public function create(array $data): OfferLetter
    {
        return $this->repository->create($data);
    }

    public function update(OfferLetter $offerLetter, array $data): OfferLetter
    {
        return $this->repository->update($offerLetter, $data);
    }

    public function markSent(OfferLetter $offerLetter): OfferLetter
    {
        return $this->repository->update($offerLetter, [
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }

    public function delete(OfferLetter $offerLetter): bool
    {
        return $this->repository->delete($offerLetter);
    }
}
