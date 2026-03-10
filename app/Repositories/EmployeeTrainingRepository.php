<?php

namespace App\Repositories;

use App\Models\EmployeeTraining;
use App\Models\Training;

/**
 * Repository for EmployeeTraining data access.
 */
class EmployeeTrainingRepository
{
    /**
     * Assign employees to a training.
     *
     * @param  array<int>  $employeeIds
     */
    public function assignEmployees(Training $training, array $employeeIds): int
    {
        $created = 0;
        foreach ($employeeIds as $employeeId) {
            $id = is_array($employeeId) ? (int) reset($employeeId) : (int) $employeeId;
            if ($id <= 0) {
                continue;
            }
            $exists = EmployeeTraining::where('training_id', $training->id)
                ->where('employee_id', $id)
                ->exists();
            if (!$exists) {
                EmployeeTraining::create([
                    'training_id' => $training->id,
                    'employee_id' => $id,
                    'status' => 'enrolled',
                ]);
                $created++;
            }
        }

        return $created;
    }

    /**
     * Remove employee from training.
     */
    public function unassign(EmployeeTraining $employeeTraining): bool
    {
        return $employeeTraining->delete();
    }

    /**
     * Update employee training status.
     */
    public function updateStatus(EmployeeTraining $employeeTraining, array $data): EmployeeTraining
    {
        $employeeTraining->update($data);

        return $employeeTraining->fresh();
    }
}
