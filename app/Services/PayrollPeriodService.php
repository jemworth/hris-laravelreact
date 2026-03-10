<?php

namespace App\Services;

use App\Models\PayrollPeriod;
use App\Repositories\PayrollPeriodRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for PayrollPeriod business logic.
 */
class PayrollPeriodService
{
    /** @var PayrollPeriodRepository */
    protected $repository;

    public function __construct(PayrollPeriodRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get paginated payroll periods.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<PayrollPeriod>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Get all payroll periods.
     *
     * @return Collection<int, PayrollPeriod>
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Find payroll period by ID.
     */
    public function find(int $id): ?PayrollPeriod
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new payroll period with business rules applied.
     */
    public function create(array $data): PayrollPeriod
    {
        return $this->repository->create($data);
    }

    /**
     * Update a payroll period with business rules applied.
     */
    public function update(PayrollPeriod $payrollPeriod, array $data): PayrollPeriod
    {
        return $this->repository->update($payrollPeriod, $data);
    }

    /**
     * Delete a payroll period.
     */
    public function delete(PayrollPeriod $payrollPeriod): bool
    {
        return $this->repository->delete($payrollPeriod);
    }
}
