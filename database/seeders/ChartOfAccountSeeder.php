<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use Illuminate\Database\Seeder;

/**
 * Seed default chart of accounts.
 */
class ChartOfAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['code' => '1000', 'name' => 'Assets', 'type' => 'asset', 'parent_id' => null],
            ['code' => '1100', 'name' => 'Cash', 'type' => 'asset', 'parent_id' => null],
            ['code' => '1200', 'name' => 'Accounts Receivable', 'type' => 'asset', 'parent_id' => null],
            ['code' => '2000', 'name' => 'Liabilities', 'type' => 'liability', 'parent_id' => null],
            ['code' => '2100', 'name' => 'Accounts Payable', 'type' => 'liability', 'parent_id' => null],
            ['code' => '2200', 'name' => 'Salaries Payable', 'type' => 'liability', 'parent_id' => null],
            ['code' => '3000', 'name' => 'Equity', 'type' => 'equity', 'parent_id' => null],
            ['code' => '3100', 'name' => 'Retained Earnings', 'type' => 'equity', 'parent_id' => null],
            ['code' => '4000', 'name' => 'Revenue', 'type' => 'revenue', 'parent_id' => null],
            ['code' => '4100', 'name' => 'Service Revenue', 'type' => 'revenue', 'parent_id' => null],
            ['code' => '5000', 'name' => 'Expenses', 'type' => 'expense', 'parent_id' => null],
            ['code' => '5100', 'name' => 'Salaries Expense', 'type' => 'expense', 'parent_id' => null],
            ['code' => '5200', 'name' => 'SSS Expense', 'type' => 'expense', 'parent_id' => null],
            ['code' => '5300', 'name' => 'PhilHealth Expense', 'type' => 'expense', 'parent_id' => null],
            ['code' => '5400', 'name' => 'Pag-IBIG Expense', 'type' => 'expense', 'parent_id' => null],
        ];

        foreach ($accounts as $a) {
            ChartOfAccount::firstOrCreate(
                ['code' => $a['code']],
                ['name' => $a['name'], 'type' => $a['type'], 'parent_id' => $a['parent_id']]
            );
        }
    }
}
