<?php

namespace Database\Seeders;

use App\Models\AllowanceType;
use Illuminate\Database\Seeder;

/**
 * Seeds allowance types.
 */
class AllowanceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['name' => 'Transportation Allowance', 'code' => 'TA', 'type' => 'Fixed', 'amount' => 2000, 'is_taxable' => true],
            ['name' => 'Meal Allowance', 'code' => 'MA', 'type' => 'Fixed', 'amount' => 1500, 'is_taxable' => true],
            ['name' => 'Communication Allowance', 'code' => 'CA', 'type' => 'Fixed', 'amount' => 500, 'is_taxable' => true],
            ['name' => 'Clothing Allowance', 'code' => 'CLA', 'type' => 'Fixed', 'amount' => 3000, 'is_taxable' => false],
            ['name' => '13th Month Pay', 'code' => '13MP', 'type' => 'Percentage', 'amount' => 8.33, 'is_taxable' => false],
            ['name' => 'Performance Bonus', 'code' => 'PB', 'type' => 'Fixed', 'amount' => 5000, 'is_taxable' => true],
            ['name' => 'Rice Subsidy', 'code' => 'RS', 'type' => 'Fixed', 'amount' => 1500, 'is_taxable' => false],
        ];

        foreach ($types as $type) {
            AllowanceType::firstOrCreate(['code' => $type['code']], array_merge($type, ['is_active' => true]));
        }
    }
}
