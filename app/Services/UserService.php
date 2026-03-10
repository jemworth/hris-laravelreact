<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

/**
 * Service for User business logic.
 */
class UserService
{
    /** @var UserRepository */
    protected $repository;

    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get paginated users.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<User>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $sortBy, $sortOrder);
    }

    /**
     * Find user by ID.
     */
    public function find(int $id): ?User
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new user.
     *
     * @param  array  $data  Must include password (plain text), roles (array of role names). Optional employee_id to link.
     * @return User
     */
    public function create(array $data): User
    {
        $roles = $data['roles'] ?? [];
        $employeeId = $data['employee_id'] ?? null;
        unset($data['roles'], $data['employee_id']);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user = $this->repository->create($data);

        if (! empty($roles)) {
            $user->syncRoles($roles);
        }

        if ($employeeId) {
            \App\Models\Employee::where('id', $employeeId)->update(['user_id' => $user->id]);
        }

        return $user->fresh();
    }

    /**
     * Update a user.
     *
     * @param  array  $data  May include roles (array of role names), password (plain text, optional), employee_id (optional).
     * @return User
     */
    public function update(User $user, array $data): User
    {
        $roles = $data['roles'] ?? null;
        $employeeId = $data['employee_id'] ?? null;
        unset($data['roles'], $data['employee_id']);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $updated = $this->repository->update($user, $data);

        if ($roles !== null) {
            $updated->syncRoles($roles);
        }

        \App\Models\Employee::where('user_id', $user->id)->update(['user_id' => null]);
        if ($employeeId) {
            \App\Models\Employee::where('id', $employeeId)->update(['user_id' => $user->id]);
        }

        return $updated->fresh();
    }

    /**
     * Delete a user.
     * Unlinks employee if linked before deletion.
     */
    public function delete(User $user): bool
    {
        if ($user->employee) {
            $user->employee->update(['user_id' => null]);
        }

        return $this->repository->delete($user);
    }

    /**
     * Create a login account for an employee.
     * Username = employee_id, assigns employee role.
     *
     * @param  string  $password  Plain text password (will be hashed).
     * @return User
     */
    public function createForEmployee(Employee $employee, string $password): User
    {
        $user = $this->repository->create([
            'username' => $employee->employee_id,
            'name' => $employee->first_name,
            'full_name' => $employee->full_name,
            'email' => $employee->email ?? $employee->employee_id . '@hris.local',
            'password' => Hash::make($password),
            'status' => true,
        ]);

        $user->syncRoles(['employee']);

        $employee->update(['user_id' => $user->id]);

        return $user;
    }
}
