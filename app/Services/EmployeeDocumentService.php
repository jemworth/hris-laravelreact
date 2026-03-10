<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Repositories\EmployeeDocumentRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Service for EmployeeDocument business logic.
 */
class EmployeeDocumentService
{
    public const DOCUMENT_TYPES = ['Contract', 'ID', 'Certification', 'Training', 'Other'];

    public const STORAGE_DISK = 'local';

    public const STORAGE_PATH = 'employee-documents';

    /** @var EmployeeDocumentRepository */
    protected $repository;

    public function __construct(EmployeeDocumentRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all documents for an employee.
     *
     * @return Collection<int, EmployeeDocument>
     */
    public function getByEmployee(int $employeeId): Collection
    {
        return $this->repository->getByEmployee($employeeId);
    }

    /**
     * Create a new document with file upload.
     */
    public function create(int $employeeId, array $data, ?UploadedFile $file = null): EmployeeDocument
    {
        $data['employee_id'] = $employeeId;

        if ($file) {
            $path = $file->store(self::STORAGE_PATH, self::STORAGE_DISK);
            $data['file_path'] = $path;
        } else {
            $data['file_path'] = $data['file_path'] ?? '';
        }

        return $this->repository->create($data);
    }

    /**
     * Update a document.
     */
    public function update(EmployeeDocument $document, array $data, ?UploadedFile $file = null): EmployeeDocument
    {
        if ($file) {
            if ($document->file_path && Storage::disk(self::STORAGE_DISK)->exists($document->file_path)) {
                Storage::disk(self::STORAGE_DISK)->delete($document->file_path);
            }
            $path = $file->store(self::STORAGE_PATH, self::STORAGE_DISK);
            $data['file_path'] = $path;
        }

        return $this->repository->update($document, $data);
    }

    /**
     * Delete a document and its file.
     */
    public function delete(EmployeeDocument $document): bool
    {
        if ($document->file_path && Storage::disk(self::STORAGE_DISK)->exists($document->file_path)) {
            Storage::disk(self::STORAGE_DISK)->delete($document->file_path);
        }

        return $this->repository->delete($document);
    }

    /**
     * Check if document is expiring soon (within 30 days).
     */
    public function isExpiringSoon(EmployeeDocument $document): bool
    {
        if (!$document->expiry_date) {
            return false;
        }

        return $document->expiry_date->lte(now()->addDays(30)) && $document->expiry_date->gte(now());
    }

    /**
     * Check if document is expired.
     */
    public function isExpired(EmployeeDocument $document): bool
    {
        return $document->expiry_date && $document->expiry_date->lt(now());
    }
}
