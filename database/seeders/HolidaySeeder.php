<?php

namespace Database\Seeders;

use App\Models\Holiday;
use Illuminate\Database\Seeder;

/**
 * Seeds Philippines public holidays for 2026 and 2027.
 */
class HolidaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $holidays = array_merge(
            $this->get2026Holidays(),
            $this->get2027Holidays()
        );

        foreach ($holidays as $holiday) {
            Holiday::firstOrCreate(
                ['name' => $holiday['name'], 'date' => $holiday['date']],
                array_merge($holiday, ['description' => null])
            );
        }
    }

    /**
     * Philippines holidays 2026 (based on Proclamation 1006).
     *
     * @return array<int, array{name: string, date: string, type: string, rate: float, is_recurring: bool}>
     */
    protected function get2026Holidays(): array
    {
        return [
            ['name' => "New Year's Day", 'date' => '2026-01-01', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Chinese New Year', 'date' => '2026-02-17', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'EDSA Revolution Anniversary', 'date' => '2026-02-25', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'Eidul Fitr', 'date' => '2026-03-21', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Maundy Thursday', 'date' => '2026-04-02', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Good Friday', 'date' => '2026-04-03', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Black Saturday', 'date' => '2026-04-04', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'Araw ng Kagitingan (Day of Valor)', 'date' => '2026-04-09', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Labor Day', 'date' => '2026-05-01', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Eidul Adha', 'date' => '2026-05-27', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Independence Day', 'date' => '2026-06-12', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Ninoy Aquino Day', 'date' => '2026-08-21', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'National Heroes Day', 'date' => '2026-08-31', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => "All Saints' Day", 'date' => '2026-11-01', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => "All Souls' Day", 'date' => '2026-11-02', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'Bonifacio Day', 'date' => '2026-11-30', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Feast of the Immaculate Conception', 'date' => '2026-12-08', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'Christmas Eve', 'date' => '2026-12-24', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'Christmas Day', 'date' => '2026-12-25', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Rizal Day', 'date' => '2026-12-30', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => "New Year's Eve", 'date' => '2026-12-31', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
        ];
    }

    /**
     * Philippines holidays 2027.
     *
     * @return array<int, array{name: string, date: string, type: string, rate: float, is_recurring: bool}>
     */
    protected function get2027Holidays(): array
    {
        return [
            ['name' => "New Year's Day", 'date' => '2027-01-01', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Chinese New Year', 'date' => '2027-02-06', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'EDSA Revolution Anniversary', 'date' => '2027-02-25', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'Eidul Fitr', 'date' => '2027-03-09', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Maundy Thursday', 'date' => '2027-03-25', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Good Friday', 'date' => '2027-03-26', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Black Saturday', 'date' => '2027-03-27', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'Araw ng Kagitingan (Day of Valor)', 'date' => '2027-04-09', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Labor Day', 'date' => '2027-05-01', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Eidul Adha', 'date' => '2027-05-16', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Independence Day', 'date' => '2027-06-12', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Ninoy Aquino Day', 'date' => '2027-08-21', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'National Heroes Day', 'date' => '2027-08-30', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => "All Saints' Day", 'date' => '2027-11-01', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => "All Souls' Day", 'date' => '2027-11-02', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'Bonifacio Day', 'date' => '2027-11-30', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Feast of the Immaculate Conception', 'date' => '2027-12-08', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'Christmas Eve', 'date' => '2027-12-24', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
            ['name' => 'Christmas Day', 'date' => '2027-12-25', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => 'Rizal Day', 'date' => '2027-12-30', 'type' => 'Regular', 'rate' => 2, 'is_recurring' => false],
            ['name' => "New Year's Eve", 'date' => '2027-12-31', 'type' => 'Special Non-Working', 'rate' => 1.3, 'is_recurring' => false],
        ];
    }
}
