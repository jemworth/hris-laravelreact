<?php

namespace App\Services;

use App\Models\LeaveBalance;
use App\Models\LeaveType;
use App\Repositories\LeaveBalanceRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Service for LeaveBalance business logic.
 */
class LeaveBalanceService
{
    /** @var LeaveBalanceRepository */
    protected $repository;

    public function __construct(LeaveBalanceRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get paginated leave balances.
     */
    public function paginate(int $perPage = 10, ?int $employeeId = null, ?int $year = null, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $employeeId, $year, $search, $sortBy, $sortOrder);
    }

    /**
     * Find leave balance by ID.
     */
    public function find(int $id): ?LeaveBalance
    {
        return $this->repository->find($id);
    }

    /**
     * Create leave balances for an employee for the given year (one per active leave type).
     */
    public function createForEmployee(int $employeeId, int $year): int
    {
        $leaveTypes = LeaveType::where('is_active', true)->get();
        $created = 0;

        foreach ($leaveTypes as $leaveType) {
            $entitled = (float) $leaveType->default_days_per_year;
            $existing = LeaveBalance::where('employee_id', $employeeId)
                ->where('leave_type_id', $leaveType->id)
                ->where('year', $year)
                ->exists();

            if (! $existing) {
                $this->repository->findOrCreateForEmployee($employeeId, $leaveType->id, $year, $entitled);
                $created++;
            }
        }

        return $created;
    }

    /**
     * Create leave balances for all active employees for the given year.
     */
    public function createForAllEmployees(int $year): int
    {
        $employees = \App\Models\Employee::whereIn('employment_status', ['active', 'Active'])->pluck('id');
        $total = 0;

        foreach ($employees as $employeeId) {
            $total += $this->createForEmployee($employeeId, $year);
        }

        return $total;
    }

    /**
     * Update leave balance (HR adjustment).
     */
    public function update(LeaveBalance $balance, array $data): LeaveBalance
    {
        return $this->repository->update($balance, $data);
    }
}
