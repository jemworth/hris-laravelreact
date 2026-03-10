<?php

namespace Database\Seeders;

use App\Models\DeductionType;
use Illuminate\Database\Seeder;

/**
 * Seeds deduction types.
 */
class DeductionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['name' => 'SSS', 'code' => 'SSS', 'type' => 'Fixed', 'amount' => 0, 'is_government' => true],
            ['name' => 'PhilHealth', 'code' => 'PH', 'type' => 'Fixed', 'amount' => 0, 'is_government' => true],
            ['name' => 'Pag-IBIG', 'code' => 'HDMF', 'type' => 'Fixed', 'amount' => 0, 'is_government' => true],
            ['name' => 'Withholding Tax', 'code' => 'WHT', 'type' => 'Fixed', 'amount' => 0, 'is_government' => true],
            ['name' => 'Salary Loan', 'code' => 'SL', 'type' => 'Loan', 'amount' => 0, 'is_government' => false],
            ['name' => 'SSS Loan', 'code' => 'SSSL', 'type' => 'Loan', 'amount' => 0, 'is_government' => false],
            ['name' => 'Pag-IBIG Loan', 'code' => 'HDMFL', 'type' => 'Loan', 'amount' => 0, 'is_government' => false],
            ['name' => 'Union Dues', 'code' => 'UD', 'type' => 'Fixed', 'amount' => 50, 'is_government' => false],
            ['name' => 'Cooperative', 'code' => 'COOP', 'type' => 'Fixed', 'amount' => 100, 'is_government' => false],
        ];

        foreach ($types as $type) {
            DeductionType::firstOrCreate(['code' => $type['code']], array_merge($type, ['is_active' => true]));
        }
    }
}
