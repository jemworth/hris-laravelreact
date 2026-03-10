<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\OnboardingTask;
use App\Repositories\OnboardingTaskRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for OnboardingTask business logic.
 */
class OnboardingTaskService
{
    /** @var OnboardingTaskRepository */
    protected $repository;

    public function __construct(OnboardingTaskRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getTemplates(): Collection
    {
        return $this->repository->getTemplates();
    }

    public function getByEmployee(int $employeeId): Collection
    {
        return $this->repository->getByEmployee($employeeId);
    }

    /**
     * Create onboarding tasks for a new employee from templates.
     *
     * @return Collection<int, OnboardingTask>
     */
    public function createFromTemplatesForEmployee(Employee $employee, ?Carbon $startDate = null): Collection
    {
        $templates = $this->repository->getTemplates();
        $start = $startDate ?? $employee->date_hired ?? now();
        $tasks = collect();

        foreach ($templates as $template) {
            $task = $this->repository->createFromTemplate($template, $employee->id, $start);
            $tasks->push($task);
        }

        return $tasks;
    }

    public function create(array $data): OnboardingTask
    {
        return $this->repository->create($data);
    }

    public function update(OnboardingTask $task, array $data): OnboardingTask
    {
        return $this->repository->update($task, $data);
    }

    public function markComplete(OnboardingTask $task): OnboardingTask
    {
        return $this->repository->update($task, ['completed_at' => now()]);
    }

    public function delete(OnboardingTask $task): bool
    {
        return $this->repository->delete($task);
    }
}
