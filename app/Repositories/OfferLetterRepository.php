<?php

namespace App\Repositories;

use App\Models\OfferLetter;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for OfferLetter data access.
 */
class OfferLetterRepository
{
    public function getByApplicant(int $applicantId): Collection
    {
        return OfferLetter::where('applicant_id', $applicantId)
            ->with('position')
            ->orderByDesc('created_at')
            ->get();
    }

    public function create(array $data): OfferLetter
    {
        return OfferLetter::create($data);
    }

    public function find(int $id): ?OfferLetter
    {
        return OfferLetter::with(['applicant', 'position'])->find($id);
    }

    public function update(OfferLetter $offerLetter, array $data): OfferLetter
    {
        $offerLetter->update($data);

        return $offerLetter->fresh();
    }

    public function delete(OfferLetter $offerLetter): bool
    {
        return $offerLetter->delete();
    }
}
