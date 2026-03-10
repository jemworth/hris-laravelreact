<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

/**
 * Seeds sample shifts.
 */
class ShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shifts = [
            ['name' => 'Morning', 'start_time' => '08:00', 'end_time' => '17:00', 'break_minutes' => 60, 'is_night_shift' => false],
            ['name' => 'Afternoon', 'start_time' => '13:00', 'end_time' => '22:00', 'break_minutes' => 60, 'is_night_shift' => false],
            ['name' => 'Night', 'start_time' => '22:00', 'end_time' => '06:00', 'break_minutes' => 60, 'is_night_shift' => true],
        ];

        foreach ($shifts as $shift) {
            Shift::firstOrCreate(['name' => $shift['name']], $shift);
        }
    }
}
