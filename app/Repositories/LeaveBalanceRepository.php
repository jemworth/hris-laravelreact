<?php

namespace App\Repositories;

use App\Models\LeaveBalance;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Repository for LeaveBalance data access.
 */
class LeaveBalanceRepository
{
    /**
     * Get paginated leave balances.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<LeaveBalance>
     */
    public const SORTABLE = ['year', 'employee_id', 'balance', 'entitled', 'used', 'created_at'];

    public function paginate(int $perPage = 10, ?int $employeeId = null, ?int $year = null, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = LeaveBalance::with(['employee', 'leaveType']);

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        if ($year) {
            $query->where('year', $year);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('year', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($eq) use ($search) {
                        $eq->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('employee_id', 'like', "%{$search}%");
                    })
                    ->orWhereHas('leaveType', function ($lq) use ($search) {
                        $lq->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'year', 'desc');
        $query->orderBy('employee_id', 'asc');

        return $query->paginate($perPage);
    }

    /**
     * Find leave balance by ID.
     */
    public function find(int $id): ?LeaveBalance
    {
        return LeaveBalance::with(['employee', 'leaveType'])->find($id);
    }

    /**
     * Find or create leave balance for employee, leave type, and year.
     */
    public function findOrCreateForEmployee(int $employeeId, int $leaveTypeId, int $year, float $entitled = 0): LeaveBalance
    {
        $balance = LeaveBalance::firstOrCreate(
            [
                'employee_id' => $employeeId,
                'leave_type_id' => $leaveTypeId,
                'year' => $year,
            ],
            [
                'entitled' => $entitled,
                'used' => 0,
                'balance' => $entitled,
                'carried_over' => 0,
            ]
        );

        if ($balance->wasRecentlyCreated && $entitled > 0) {
            $balance->update(['entitled' => $entitled, 'balance' => $entitled]);
        }

        return $balance;
    }

    /**
     * Increment used and decrement balance for a leave balance.
     */
    public function incrementUsed(LeaveBalance $balance, float $days): LeaveBalance
    {
        $balance->increment('used', $days);
        $balance->decrement('balance', $days);

        return $balance->fresh();
    }

    /**
     * Update a leave balance record.
     */
    public function update(LeaveBalance $balance, array $data): LeaveBalance
    {
        $balance->update($data);

        return $balance->fresh();
    }
}
