<?php

namespace App\Repositories;

use App\Models\PayrollPeriod;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository for PayrollPeriod data access.
 */
class PayrollPeriodRepository
{
    /**
     * Get paginated payroll periods.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<PayrollPeriod>
     */
    public const SORTABLE = ['name', 'period_start', 'period_end', 'pay_date', 'status', 'created_at'];

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = PayrollPeriod::with('processedBy');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'period_start', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Get all payroll periods.
     *
     * @return Collection<int, PayrollPeriod>
     */
    public function all(): Collection
    {
        return PayrollPeriod::orderBy('period_start', 'desc')->get();
    }

    /**
     * Find payroll period by ID.
     */
    public function find(int $id): ?PayrollPeriod
    {
        return PayrollPeriod::with(['processedBy', 'payrolls.employee'])->find($id);
    }

    /**
     * Create a new payroll period record.
     */
    public function create(array $data): PayrollPeriod
    {
        return PayrollPeriod::create($data);
    }

    /**
     * Update a payroll period record.
     */
    public function update(PayrollPeriod $payrollPeriod, array $data): PayrollPeriod
    {
        $payrollPeriod->update($data);

        return $payrollPeriod->fresh();
    }

    /**
     * Delete a payroll period record.
     */
    public function delete(PayrollPeriod $payrollPeriod): bool
    {
        return $payrollPeriod->delete();
    }
}
