<?php

namespace App\Services;

use App\Models\Applicant;
use App\Models\Employee;
use App\Repositories\ApplicantRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Service for Applicant business logic.
 */
class ApplicantService
{
    /** @var ApplicantRepository */
    protected $repository;

    /** @var EmployeeService */
    protected $employeeService;

    /** @var OnboardingTaskService */
    protected $onboardingTaskService;

    public function __construct(
        ApplicantRepository $repository,
        EmployeeService $employeeService,
        OnboardingTaskService $onboardingTaskService
    ) {
        $this->repository = $repository;
        $this->employeeService = $employeeService;
        $this->onboardingTaskService = $onboardingTaskService;
    }

    /**
     * Get paginated applicants.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<Applicant>
     */
    public function paginate(int $perPage = 10, ?int $jobPostingId = null, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $jobPostingId, $search, $sortBy, $sortOrder);
    }

    /**
     * Find applicant by ID.
     */
    public function find(int $id): ?Applicant
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new applicant with business rules applied.
     */
    public function create(array $data): Applicant
    {
        return $this->repository->create($data);
    }

    /**
     * Update an applicant with business rules applied.
     */
    public function update(Applicant $applicant, array $data): Applicant
    {
        return $this->repository->update($applicant, $data);
    }

    /**
     * Delete an applicant.
     */
    public function delete(Applicant $applicant): bool
    {
        return $this->repository->delete($applicant);
    }

    /**
     * Hire an applicant: create employee and onboarding tasks.
     */
    public function hireApplicant(Applicant $applicant, array $employeeData): Employee
    {
        $jobPosting = $applicant->jobPosting;
        $employeeId = $this->generateNextEmployeeId();

        $data = array_merge([
            'employee_id' => $employeeId,
            'first_name' => $applicant->first_name,
            'last_name' => $applicant->last_name,
            'middle_name' => $applicant->middle_name,
            'email' => $applicant->email,
            'phone' => $applicant->phone,
            'address' => $applicant->address,
            'department_id' => $employeeData['department_id'] ?? optional($jobPosting)->department_id,
            'position_id' => $employeeData['position_id'] ?? optional($jobPosting)->position_id,
            'date_hired' => $employeeData['date_hired'] ?? now(),
            'monthly_salary' => $employeeData['monthly_salary'] ?? 0,
            'employment_type' => $employeeData['employment_type'] ?? 'Regular',
            'employment_status' => 'Active',
        ], $employeeData);

        $result = $this->employeeService->create($data);
        $employee = $result['employee'];
        $this->onboardingTaskService->createFromTemplatesForEmployee($employee, $employee->date_hired);
        $this->repository->update($applicant, ['status' => 'Hired']);

        return $employee;
    }

    /**
     * Generate next employee ID (e.g. EMP-009).
     */
    protected function generateNextEmployeeId(): string
    {
        $ids = Employee::where('employee_id', 'like', 'EMP-%')->pluck('employee_id');
        $max = 0;
        foreach ($ids as $id) {
            $num = (int) preg_replace('/^EMP-/', '', $id);
            if ($num > $max) {
                $max = $num;
            }
        }

        return 'EMP-' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }
}
