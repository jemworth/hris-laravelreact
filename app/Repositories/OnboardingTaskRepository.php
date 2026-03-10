<?php

namespace App\Repositories;

use App\Models\OnboardingTask;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for OnboardingTask data access.
 */
class OnboardingTaskRepository
{
    public function getTemplates(): Collection
    {
        return OnboardingTask::where('is_template', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getByEmployee(int $employeeId): Collection
    {
        return OnboardingTask::where('employee_id', $employeeId)
            ->where('is_template', false)
            ->with('assignedTo')
            ->orderBy('sort_order')
            ->orderBy('due_date')
            ->get();
    }

    public function create(array $data): OnboardingTask
    {
        return OnboardingTask::create($data);
    }

    public function createFromTemplate(OnboardingTask $template, int $employeeId, ?\DateTimeInterface $startDate = null): OnboardingTask
    {
        $dueDate = null;
        if ($startDate) {
            $carbon = \Carbon\Carbon::instance($startDate);
            $dueDate = $carbon->copy()->addDays($template->sort_order + 1);
        }

        return $this->create([
            'task' => $template->task,
            'due_date' => $dueDate,
            'assigned_to' => $template->assigned_to,
            'employee_id' => $employeeId,
            'is_template' => false,
            'sort_order' => $template->sort_order,
        ]);
    }

    public function find(int $id): ?OnboardingTask
    {
        return OnboardingTask::find($id);
    }

    public function update(OnboardingTask $task, array $data): OnboardingTask
    {
        $task->update($data);

        return $task->fresh();
    }

    public function delete(OnboardingTask $task): bool
    {
        return $task->delete();
    }
}
