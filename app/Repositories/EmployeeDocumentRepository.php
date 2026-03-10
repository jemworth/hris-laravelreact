<?php

namespace App\Repositories;

use App\Models\EmployeeDocument;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for EmployeeDocument data access.
 */
class EmployeeDocumentRepository
{
    /**
     * Get all documents for an employee.
     *
     * @return Collection<int, EmployeeDocument>
     */
    public function getByEmployee(int $employeeId): Collection
    {
        return EmployeeDocument::where('employee_id', $employeeId)->orderByDesc('created_at')->get();
    }

    /**
     * Create a new document record.
     */
    public function create(array $data): EmployeeDocument
    {
        return EmployeeDocument::create($data);
    }

    /**
     * Find document by ID.
     */
    public function find(int $id): ?EmployeeDocument
    {
        return EmployeeDocument::find($id);
    }

    /**
     * Update a document.
     */
    public function update(EmployeeDocument $document, array $data): EmployeeDocument
    {
        $document->update($data);

        return $document->fresh();
    }

    /**
     * Delete a document.
     */
    public function delete(EmployeeDocument $document): bool
    {
        return $document->delete();
    }
}
