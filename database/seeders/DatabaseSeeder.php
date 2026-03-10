<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\Position;
use App\Models\SssContributionRange;
use App\Models\PhilhealthContributionRange;
use App\Models\PagibigContributionRange;
use App\Models\LeaveType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * Seeds the HRIS database with admin user, roles, permissions,
 * SSS/PhilHealth/Pag-IBIG contribution ranges (Philippines 2024),
 * sample leave types, departments, and positions.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedRolesAndPermissions();
        $this->seedAdminUser();
        $this->seedDepartments();
        $this->seedPositions();
        $this->seedSssRanges();
        $this->seedPhilhealthRanges();
        $this->seedPagibigRanges();
        $this->seedLeaveTypes();
        $this->seedShifts();
        $this->seedAllowanceTypes();
        $this->seedDeductionTypes();
        $this->seedEmployees();
        $this->seedJobPostings();
        $this->seedAnnouncements();
        $this->call(PerformanceSeeder::class);
        $this->call(OnboardingTaskSeeder::class);
        $this->call(ChartOfAccountSeeder::class);
        $this->call(AssetCategorySeeder::class);
        $this->call(HolidaySeeder::class);
        $this->call(EssUserSeeder::class);
    }

    /**
     * Seed default roles and permissions.
     */
    protected function seedRolesAndPermissions(): void
    {
        $permissions = [
            'view dashboard',
            'view employees', 'create employees', 'edit employees', 'delete employees',
            'view departments', 'create departments', 'edit departments', 'delete departments',
            'view positions', 'create positions', 'edit positions', 'delete positions',
            'view sss ranges', 'create sss ranges', 'edit sss ranges', 'delete sss ranges',
            'view philhealth ranges', 'create philhealth ranges', 'edit philhealth ranges', 'delete philhealth ranges',
            'view pagibig ranges', 'create pagibig ranges', 'edit pagibig ranges', 'delete pagibig ranges',
            'view leave types', 'create leave types', 'edit leave types', 'delete leave types',
            'view leave requests', 'create leave requests', 'edit leave requests', 'approve leave requests',
            'view attendance', 'create attendance', 'delete attendance',
            'view holidays', 'create holidays', 'edit holidays', 'delete holidays',
            'view allowances', 'create allowances', 'edit allowances', 'delete allowances',
            'view deductions', 'create deductions', 'edit deductions', 'delete deductions',
            'view payroll periods', 'create payroll periods', 'edit payroll periods', 'process payroll',
            'view payroll',
            'view job postings', 'create job postings', 'edit job postings', 'manage applicants',
            'view announcements', 'create announcements', 'edit announcements', 'delete announcements',
            'manage users', 'manage roles', 'manage permissions',
            'view ess',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->givePermissionTo(Permission::all());

        $hrRole = Role::firstOrCreate(['name' => 'hr', 'guard_name' => 'web']);
        $hrPermissions = Permission::whereNotIn('name', ['manage roles', 'manage permissions'])->pluck('name')->toArray();
        $hrRole->syncPermissions($hrPermissions);

        $employeeRole = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'web']);
        $employeeRole->givePermissionTo(Permission::firstOrCreate(['name' => 'view ess', 'guard_name' => 'web']));
    }

    /**
     * Seed admin user (username: admin, password: password).
     */
    protected function seedAdminUser(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin',
                'full_name' => 'System Administrator',
                'email' => 'admin@hris.local',
                'password' => Hash::make('password'),
                'status' => true,
            ]
        )->assignRole('admin');
    }

    /**
     * Seed sample departments.
     */
    protected function seedDepartments(): void
    {
        $departments = [
            ['name' => 'Human Resources', 'code' => 'HR', 'description' => 'Human Resources and Administration'],
            ['name' => 'Finance', 'code' => 'FIN', 'description' => 'Finance and Accounting'],
            ['name' => 'Information Technology', 'code' => 'IT', 'description' => 'IT and Systems'],
            ['name' => 'Operations', 'code' => 'OPS', 'description' => 'Operations and Logistics'],
            ['name' => 'Sales & Marketing', 'code' => 'SM', 'description' => 'Sales and Marketing'],
        ];

        foreach ($departments as $dept) {
            Department::firstOrCreate(['code' => $dept['code']], $dept);
        }
    }

    /**
     * Seed sample positions.
     */
    protected function seedPositions(): void
    {
        $positions = [
            ['name' => 'HR Manager', 'code' => 'HRM', 'department_code' => 'HR'],
            ['name' => 'HR Officer', 'code' => 'HRO', 'department_code' => 'HR'],
            ['name' => 'Accountant', 'code' => 'ACC', 'department_code' => 'FIN'],
            ['name' => 'IT Specialist', 'code' => 'ITS', 'department_code' => 'IT'],
            ['name' => 'Operations Manager', 'code' => 'OPM', 'department_code' => 'OPS'],
            ['name' => 'Sales Representative', 'code' => 'SR', 'department_code' => 'SM'],
        ];

        foreach ($positions as $pos) {
            $dept = Department::where('code', $pos['department_code'])->first();
            $data = [
                'name' => $pos['name'],
                'code' => $pos['code'],
                'department_id' => $dept ? $dept->id : null,
            ];
            Position::firstOrCreate(['code' => $pos['code']], $data);
        }
    }

    /**
     * Seed SSS contribution ranges (Philippines 2024 rates).
     */
    protected function seedSssRanges(): void
    {
        $ranges = [
            ['salary_min' => 0, 'salary_max' => 4999, 'employee_contribution' => 135, 'employer_contribution' => 320, 'total_contribution' => 455, 'monthly_salary_credit' => 3000, 'sort_order' => 1],
            ['salary_min' => 5000, 'salary_max' => 7499, 'employee_contribution' => 160, 'employer_contribution' => 400, 'total_contribution' => 560, 'monthly_salary_credit' => 5000, 'sort_order' => 2],
            ['salary_min' => 7500, 'salary_max' => 9999, 'employee_contribution' => 192, 'employer_contribution' => 480, 'total_contribution' => 672, 'monthly_salary_credit' => 7500, 'sort_order' => 3],
            ['salary_min' => 10000, 'salary_max' => 14999, 'employee_contribution' => 224, 'employer_contribution' => 560, 'total_contribution' => 784, 'monthly_salary_credit' => 10000, 'sort_order' => 4],
            ['salary_min' => 15000, 'salary_max' => 19999, 'employee_contribution' => 288, 'employer_contribution' => 720, 'total_contribution' => 1008, 'monthly_salary_credit' => 15000, 'sort_order' => 5],
            ['salary_min' => 20000, 'salary_max' => 999999999, 'employee_contribution' => 320, 'employer_contribution' => 800, 'total_contribution' => 1120, 'monthly_salary_credit' => 20000, 'sort_order' => 6],
        ];

        foreach ($ranges as $i => $range) {
            SssContributionRange::updateOrCreate(
                ['salary_min' => $range['salary_min'], 'salary_max' => $range['salary_max']],
                array_merge($range, ['effective_from' => '2024-01-01', 'effective_to' => null])
            );
        }
    }

    /**
     * Seed PhilHealth contribution ranges (Philippines 2024 rates).
     * 5% total premium: min 500 (salary <= 10k), max 5000 (salary >= 100k).
     */
    protected function seedPhilhealthRanges(): void
    {
        $ranges = [
            ['salary_min' => 0, 'salary_max' => 10000, 'employee_contribution' => 250, 'employer_contribution' => 250, 'total_contribution' => 500, 'premium_base' => 500, 'sort_order' => 1],
            ['salary_min' => 10000.01, 'salary_max' => 19999.99, 'employee_contribution' => 375, 'employer_contribution' => 375, 'total_contribution' => 750, 'premium_base' => 750, 'sort_order' => 2],
            ['salary_min' => 20000, 'salary_max' => 29999.99, 'employee_contribution' => 625, 'employer_contribution' => 625, 'total_contribution' => 1250, 'premium_base' => 1250, 'sort_order' => 3],
            ['salary_min' => 30000, 'salary_max' => 39999.99, 'employee_contribution' => 875, 'employer_contribution' => 875, 'total_contribution' => 1750, 'premium_base' => 1750, 'sort_order' => 4],
            ['salary_min' => 40000, 'salary_max' => 49999.99, 'employee_contribution' => 1125, 'employer_contribution' => 1125, 'total_contribution' => 2250, 'premium_base' => 2250, 'sort_order' => 5],
            ['salary_min' => 50000, 'salary_max' => 99999.99, 'employee_contribution' => 2500, 'employer_contribution' => 2500, 'total_contribution' => 5000, 'premium_base' => 5000, 'sort_order' => 6],
            ['salary_min' => 100000, 'salary_max' => 999999999, 'employee_contribution' => 2500, 'employer_contribution' => 2500, 'total_contribution' => 5000, 'premium_base' => 5000, 'sort_order' => 7],
        ];

        foreach ($ranges as $range) {
            PhilhealthContributionRange::updateOrCreate(
                ['salary_min' => $range['salary_min'], 'salary_max' => $range['salary_max']],
                array_merge($range, ['effective_from' => '2024-01-01', 'effective_to' => null])
            );
        }
    }

    /**
     * Seed Pag-IBIG contribution ranges (Philippines 2024 rates).
     * <= 1500: 1% emp, 2% employer; > 1500: 2% each; max 10000 MFS = 200 each.
     */
    protected function seedPagibigRanges(): void
    {
        $ranges = [
            ['salary_min' => 0, 'salary_max' => 1500, 'employee_contribution' => 15, 'employer_contribution' => 30, 'total_contribution' => 45, 'contribution_rate' => 3, 'sort_order' => 1],
            ['salary_min' => 1500.01, 'salary_max' => 4999.99, 'employee_contribution' => 50, 'employer_contribution' => 50, 'total_contribution' => 100, 'contribution_rate' => 4, 'sort_order' => 2],
            ['salary_min' => 5000, 'salary_max' => 9999.99, 'employee_contribution' => 100, 'employer_contribution' => 100, 'total_contribution' => 200, 'contribution_rate' => 4, 'sort_order' => 3],
            ['salary_min' => 10000, 'salary_max' => 999999999, 'employee_contribution' => 200, 'employer_contribution' => 200, 'total_contribution' => 400, 'contribution_rate' => 4, 'sort_order' => 4],
        ];

        foreach ($ranges as $range) {
            PagibigContributionRange::updateOrCreate(
                ['salary_min' => $range['salary_min'], 'salary_max' => $range['salary_max']],
                array_merge($range, ['effective_from' => '2024-02-01', 'effective_to' => null])
            );
        }
    }

    /**
     * Seed sample leave types.
     */
    protected function seedLeaveTypes(): void
    {
        $types = [
            ['name' => 'Vacation Leave', 'code' => 'VL', 'default_days_per_year' => 15, 'is_paid' => true, 'requires_approval' => true, 'sort_order' => 1],
            ['name' => 'Sick Leave', 'code' => 'SL', 'default_days_per_year' => 15, 'is_paid' => true, 'requires_approval' => true, 'sort_order' => 2],
            ['name' => 'Emergency Leave', 'code' => 'EL', 'default_days_per_year' => 5, 'is_paid' => true, 'requires_approval' => true, 'sort_order' => 3],
            ['name' => 'Maternity Leave', 'code' => 'ML', 'default_days_per_year' => 105, 'is_paid' => true, 'requires_approval' => true, 'sort_order' => 4],
            ['name' => 'Paternity Leave', 'code' => 'PL', 'default_days_per_year' => 7, 'is_paid' => true, 'requires_approval' => true, 'sort_order' => 5],
            ['name' => 'Bereavement Leave', 'code' => 'BL', 'default_days_per_year' => 5, 'is_paid' => true, 'requires_approval' => true, 'sort_order' => 6],
            ['name' => 'Leave Without Pay', 'code' => 'LWOP', 'default_days_per_year' => 0, 'is_paid' => false, 'requires_approval' => true, 'sort_order' => 7],
        ];

        foreach ($types as $type) {
            LeaveType::firstOrCreate(['code' => $type['code']], $type);
        }
    }

    /**
     * Seed sample shifts.
     */
    protected function seedShifts(): void
    {
        $this->call(ShiftSeeder::class);
    }

    /**
     * Seed allowance types.
     */
    protected function seedAllowanceTypes(): void
    {
        $this->call(AllowanceTypeSeeder::class);
    }

    /**
     * Seed deduction types.
     */
    protected function seedDeductionTypes(): void
    {
        $this->call(DeductionTypeSeeder::class);
    }

    /**
     * Seed sample employees.
     */
    protected function seedEmployees(): void
    {
        $this->call(EmployeeSeeder::class);
    }

    /**
     * Seed sample job postings.
     */
    protected function seedJobPostings(): void
    {
        $this->call(JobPostingSeeder::class);
    }

    /**
     * Seed sample announcements.
     */
    protected function seedAnnouncements(): void
    {
        $this->call(AnnouncementSeeder::class);
    }
}
