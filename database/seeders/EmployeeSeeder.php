<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Seeder;

/**
 * Seeds sample employees.
 */
class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = [
            ['employee_id' => 'EMP-001', 'first_name' => 'Juan', 'last_name' => 'Dela Cruz', 'middle_name' => 'Santos', 'email' => 'juan.delacruz@company.com', 'department_code' => 'HR', 'position_code' => 'HRM', 'monthly_salary' => 45000, 'employment_type' => 'Regular', 'employment_status' => 'Active'],
            ['employee_id' => 'EMP-002', 'first_name' => 'Maria', 'last_name' => 'Santos', 'middle_name' => 'Garcia', 'email' => 'maria.santos@company.com', 'department_code' => 'HR', 'position_code' => 'HRO', 'monthly_salary' => 28000, 'employment_type' => 'Regular', 'employment_status' => 'Active'],
            ['employee_id' => 'EMP-003', 'first_name' => 'Pedro', 'last_name' => 'Reyes', 'middle_name' => null, 'email' => 'pedro.reyes@company.com', 'department_code' => 'FIN', 'position_code' => 'ACC', 'monthly_salary' => 35000, 'employment_type' => 'Regular', 'employment_status' => 'Active'],
            ['employee_id' => 'EMP-004', 'first_name' => 'Ana', 'last_name' => 'Bautista', 'middle_name' => 'Lopez', 'email' => 'ana.bautista@company.com', 'department_code' => 'IT', 'position_code' => 'ITS', 'monthly_salary' => 38000, 'employment_type' => 'Regular', 'employment_status' => 'Active'],
            ['employee_id' => 'EMP-005', 'first_name' => 'Carlos', 'last_name' => 'Mendoza', 'middle_name' => null, 'email' => 'carlos.mendoza@company.com', 'department_code' => 'OPS', 'position_code' => 'OPM', 'monthly_salary' => 42000, 'employment_type' => 'Regular', 'employment_status' => 'Active'],
            ['employee_id' => 'EMP-006', 'first_name' => 'Rosa', 'last_name' => 'Villanueva', 'middle_name' => 'Diaz', 'email' => 'rosa.villanueva@company.com', 'department_code' => 'SM', 'position_code' => 'SR', 'monthly_salary' => 25000, 'employment_type' => 'Regular', 'employment_status' => 'Active'],
            ['employee_id' => 'EMP-007', 'first_name' => 'Luis', 'last_name' => 'Fernandez', 'middle_name' => 'Ramos', 'email' => 'luis.fernandez@company.com', 'department_code' => 'IT', 'position_code' => 'ITS', 'monthly_salary' => 32000, 'employment_type' => 'Contractual', 'employment_status' => 'Active'],
            ['employee_id' => 'EMP-008', 'first_name' => 'Elena', 'last_name' => 'Torres', 'middle_name' => null, 'email' => 'elena.torres@company.com', 'department_code' => 'FIN', 'position_code' => 'ACC', 'monthly_salary' => 30000, 'employment_type' => 'Regular', 'employment_status' => 'Active'],
        ];

        foreach ($employees as $row) {
            $dept = Department::where('code', $row['department_code'])->first();
            $pos = Position::where('code', $row['position_code'])->first();

            $data = [
                'employee_id' => $row['employee_id'],
                'first_name' => $row['first_name'],
                'last_name' => $row['last_name'],
                'middle_name' => $row['middle_name'],
                'email' => $row['email'],
                'department_id' => $dept ? $dept->id : null,
                'position_id' => $pos ? $pos->id : null,
                'monthly_salary' => $row['monthly_salary'],
                'employment_type' => $row['employment_type'],
                'employment_status' => $row['employment_status'],
                'date_hired' => now()->subMonths(rand(6, 36)),
                'working_days_per_month' => 22,
            ];

            Employee::updateOrCreate(['employee_id' => $row['employee_id']], $data);
        }
    }
}
