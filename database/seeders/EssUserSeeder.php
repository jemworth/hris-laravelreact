<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Creates User accounts for employees and links them.
 * Username = employee_id, password = password, role = employee.
 * Sets employee PIN for time clock (PIN = employee_id).
 */
class EssUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::whereNull('user_id')->get();

        foreach ($employees as $employee) {
            $user = User::updateOrCreate(
                ['username' => $employee->employee_id],
                [
                    'name' => $employee->first_name,
                    'full_name' => $employee->full_name,
                    'email' => $employee->email ?? $employee->employee_id . '@hris.local',
                    'password' => Hash::make('password'),
                    'status' => true,
                ]
            );

            $user->syncRoles(['employee']);

            $employee->update([
                'user_id' => $user->id,
                'pin' => $employee->pin ?? $employee->employee_id,
            ]);
        }
    }
}
