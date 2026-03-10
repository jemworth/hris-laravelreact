<?php

namespace App\Services;

use App\Models\Training;
use App\Repositories\EmployeeTrainingRepository;
use App\Repositories\TrainingRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Service for Training business logic.
 */
class TrainingService
{
    /** @var TrainingRepository */
    protected $repository;

    /** @var EmployeeTrainingRepository */
    protected $employeeTrainingRepository;

    public function __construct(
        TrainingRepository $repository,
        EmployeeTrainingRepository $employeeTrainingRepository
    ) {
        $this->repository = $repository;
        $this->employeeTrainingRepository = $employeeTrainingRepository;
    }

    /**
     * Paginate trainings.
     *
     * @return LengthAwarePaginator<int, Training>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Create a new training.
     */
    public function create(array $data): Training
    {
        return $this->repository->create($data);
    }

    /**
     * Update a training.
     */
    public function update(Training $training, array $data): Training
    {
        return $this->repository->update($training, $data);
    }

    /**
     * Delete a training.
     */
    public function delete(Training $training): bool
    {
        return $this->repository->delete($training);
    }

    /**
     * Find training with assigned employees.
     */
    public function findWithEmployees(int $id): ?Training
    {
        return $this->repository->findWithEmployees($id);
    }

    /**
     * Assign employees to a training.
     *
     * @param  array<int>  $employeeIds
     */
    public function assignEmployees(Training $training, array $employeeIds): int
    {
        return $this->employeeTrainingRepository->assignEmployees($training, $employeeIds);
    }

    /**
     * Unassign employee from training.
     */
    public function unassignEmployee(int $employeeTrainingId): bool
    {
        $et = \App\Models\EmployeeTraining::find($employeeTrainingId);

        return $et ? $this->employeeTrainingRepository->unassign($et) : false;
    }

    /**
     * Update employee training status.
     */
    public function updateEmployeeTrainingStatus(int $employeeTrainingId, array $data): ?\App\Models\EmployeeTraining
    {
        $et = \App\Models\EmployeeTraining::find($employeeTrainingId);

        return $et ? $this->employeeTrainingRepository->updateStatus($et, $data) : null;
    }

    /**
     * Get employees for dropdown.
     */
    public function getEmployeesForDropdown()
    {
        return $this->repository->getEmployeesForDropdown();
    }
}
