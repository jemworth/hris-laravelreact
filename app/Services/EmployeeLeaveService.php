<?php

namespace App\Services;

use App\Models\EmployeeLeave;
use App\Repositories\EmployeeLeaveRepository;
use App\Repositories\LeaveBalanceRepository;
use App\Services\ActivityLogService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Service for EmployeeLeave business logic.
 */
class EmployeeLeaveService
{
    /** @var EmployeeLeaveRepository */
    protected $repository;

    /** @var LeaveBalanceRepository */
    protected $leaveBalanceRepository;

    /** @var ActivityLogService */
    protected $activityLog;

    /** @var NotificationService */
    protected $notificationService;

    public function __construct(
        EmployeeLeaveRepository $repository,
        LeaveBalanceRepository $leaveBalanceRepository,
        ActivityLogService $activityLog,
        NotificationService $notificationService
    ) {
        $this->repository = $repository;
        $this->leaveBalanceRepository = $leaveBalanceRepository;
        $this->activityLog = $activityLog;
        $this->notificationService = $notificationService;
    }

    /**
     * Get paginated employee leaves.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<EmployeeLeave>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find employee leave by ID.
     */
    public function find(int $id): ?EmployeeLeave
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new employee leave with business rules applied.
     */
    public function create(array $data): EmployeeLeave
    {
        $leave = $this->repository->create($data);
        $this->activityLog->logCreate($leave->fresh());
        $this->notificationService->notifyNewLeaveRequest($leave->fresh());

        return $leave;
    }

    /**
     * Update an employee leave with business rules applied.
     */
    public function update(EmployeeLeave $employeeLeave, array $data): EmployeeLeave
    {
        $old = $employeeLeave->getAttributes();
        $updated = $this->repository->update($employeeLeave, $data);
        $this->activityLog->logUpdate($updated, $old, $updated->getAttributes());

        return $updated;
    }

    /**
     * Delete an employee leave.
     */
    public function delete(EmployeeLeave $employeeLeave): bool
    {
        $this->activityLog->logDelete($employeeLeave);
        return $this->repository->delete($employeeLeave);
    }

    /**
     * Approve an employee leave and decrement leave balance.
     */
    public function approve(EmployeeLeave $employeeLeave, ?string $remarks = null, int $approverLevel = 2): EmployeeLeave
    {
        if (strtolower($employeeLeave->status ?? '') !== 'pending') {
            throw new \InvalidArgumentException('Only pending leaves can be approved.');
        }

        return DB::transaction(function () use ($employeeLeave, $remarks, $approverLevel) {
            $old = $employeeLeave->getAttributes();
            $this->repository->update($employeeLeave, [
                'status' => 'Approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'approval_remarks' => $remarks,
                'approver_level' => $approverLevel,
            ]);
            $updated = $employeeLeave->fresh();
            $this->activityLog->logUpdate($updated, $old, $updated->getAttributes());

            $year = (int) $employeeLeave->start_date->format('Y');
            $leaveType = $employeeLeave->leaveType;
            $entitled = $leaveType ? (float) $leaveType->default_days_per_year : 0;
            $balance = $this->leaveBalanceRepository->findOrCreateForEmployee(
                $employeeLeave->employee_id,
                $employeeLeave->leave_type_id,
                $year,
                $entitled
            );
            $this->leaveBalanceRepository->incrementUsed($balance, (float) $employeeLeave->days);

            $updated = $employeeLeave->fresh();
            $this->notificationService->notifyLeaveApproved($updated);

            return $updated;
        });
    }

    /**
     * Reject an employee leave.
     */
    public function reject(EmployeeLeave $employeeLeave, ?string $remarks = null, int $approverLevel = 2): EmployeeLeave
    {
        if (strtolower($employeeLeave->status ?? '') !== 'pending') {
            throw new \InvalidArgumentException('Only pending leaves can be rejected.');
        }

        $old = $employeeLeave->getAttributes();
        $updated = $this->repository->update($employeeLeave, [
            'status' => 'Rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'approval_remarks' => $remarks,
            'approver_level' => $approverLevel,
        ]);
        $this->activityLog->logUpdate($updated, $old, $updated->getAttributes());
        $this->notificationService->notifyLeaveRejected($updated);

        return $updated;
    }
}
