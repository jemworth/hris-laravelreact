<?php

namespace Database\Seeders;

use App\Models\AssetCategory;
use Illuminate\Database\Seeder;

/**
 * Seed default asset categories.
 */
class AssetCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Laptop', 'code' => 'LAP'],
            ['name' => 'Desktop', 'code' => 'DESK'],
            ['name' => 'Monitor', 'code' => 'MON'],
            ['name' => 'Phone', 'code' => 'PH'],
            ['name' => 'Furniture', 'code' => 'FURN'],
            ['name' => 'Vehicle', 'code' => 'VEH'],
        ];

        foreach ($categories as $c) {
            AssetCategory::firstOrCreate(['code' => $c['code']], $c);
        }
    }
}
