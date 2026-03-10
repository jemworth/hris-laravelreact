<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Seeds default roles and permissions for HRIS.
 */
class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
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
        $adminRole->syncPermissions(Permission::all());

        $hrRole = Role::firstOrCreate(['name' => 'hr', 'guard_name' => 'web']);
        $hrPermissions = Permission::whereNotIn('name', ['manage roles', 'manage permissions'])->pluck('name')->toArray();
        $hrRole->syncPermissions($hrPermissions);

        $employeeRole = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'web']);
        $employeeRole->syncPermissions([Permission::firstOrCreate(['name' => 'view ess', 'guard_name' => 'web'])]);
    }
}
