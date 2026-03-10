<?php

namespace App\Services;

use App\Models\Employee;
use App\Repositories\EmployeeRepository;
use App\Services\ActivityLogService;
use App\Services\UserService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service for Employee business logic.
 */
class EmployeeService
{
    /** @var EmployeeRepository */
    protected $repository;

    /** @var LeaveBalanceService */
    protected $leaveBalanceService;

    /** @var ActivityLogService */
    protected $activityLog;

    /** @var UserService */
    protected $userService;

    public function __construct(
        EmployeeRepository $repository,
        LeaveBalanceService $leaveBalanceService,
        ActivityLogService $activityLog,
        UserService $userService
    ) {
        $this->repository = $repository;
        $this->leaveBalanceService = $leaveBalanceService;
        $this->activityLog = $activityLog;
        $this->userService = $userService;
    }

    /**
     * Get paginated employees.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<Employee>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Get all employees.
     *
     * @return Collection<int, Employee>
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Find employee by ID.
     */
    public function find(int $id): ?Employee
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new employee with business rules applied.
     * Creates leave balances for current year for each leave type.
     * Optionally creates a login account when create_login is true.
     *
     * @return array{employee: Employee, login_created: bool}
     */
    public function create(array $data): array
    {
        $createLogin = ! empty($data['create_login']);
        $loginPassword = $data['login_password'] ?? null;
        unset($data['create_login'], $data['login_password']);

        $employee = $this->repository->create($data);
        $this->leaveBalanceService->createForEmployee($employee->id, (int) now()->year);
        $this->activityLog->logCreate($employee->fresh());

        $loginCreated = false;
        if ($createLogin && $loginPassword) {
            $this->userService->createForEmployee($employee->fresh(), $loginPassword);
            $loginCreated = true;
        }

        return ['employee' => $employee->fresh(), 'login_created' => $loginCreated];
    }

    /**
     * Update an employee with business rules applied.
     * Optionally creates a login account when create_login is true and employee has none.
     *
     * @return array{employee: Employee, login_created: bool}
     */
    public function update(Employee $employee, array $data): array
    {
        $createLogin = ! empty($data['create_login']);
        $loginPassword = $data['login_password'] ?? null;
        unset($data['create_login'], $data['login_password']);

        $old = $employee->getAttributes();
        $updated = $this->repository->update($employee, $data);
        $this->activityLog->logUpdate($updated, $old, $updated->getAttributes());

        $loginCreated = false;
        if ($createLogin && $loginPassword && ! $updated->user_id) {
            $this->userService->createForEmployee($updated->fresh(), $loginPassword);
            $loginCreated = true;
        }

        return ['employee' => $updated->fresh(), 'login_created' => $loginCreated];
    }

    /**
     * Delete an employee.
     */
    public function delete(Employee $employee): bool
    {
        $this->activityLog->logDelete($employee);
        return $this->repository->delete($employee);
    }
}
