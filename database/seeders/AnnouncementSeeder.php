<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeds sample announcements.
 */
class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('username', 'admin')->first();

        $announcements = [
            [
                'title' => 'Welcome to HRIS',
                'content' => 'Welcome to our new Human Resource Information System. Please take time to explore the features and update your profile information.',
                'priority' => 'High',
                'publish_date' => now()->toDateString(),
                'expiry_date' => null,
                'is_published' => true,
            ],
            [
                'title' => 'Payroll Schedule Reminder',
                'content' => 'Payroll for this month will be processed on the 25th. Please ensure all attendance and leave records are submitted by the 20th.',
                'priority' => 'Normal',
                'publish_date' => now()->toDateString(),
                'expiry_date' => now()->endOfMonth()->toDateString(),
                'is_published' => true,
            ],
            [
                'title' => 'Office Holiday - Independence Day',
                'content' => 'The office will be closed on June 12 in observance of Independence Day. Regular operations will resume the following day.',
                'priority' => 'Normal',
                'publish_date' => now()->toDateString(),
                'expiry_date' => now()->addMonths(4)->toDateString(),
                'is_published' => true,
            ],
            [
                'title' => 'Benefits Enrollment Period',
                'content' => 'The annual benefits enrollment period is now open. Please contact HR if you wish to make changes to your health insurance or other benefits.',
                'priority' => 'High',
                'publish_date' => now()->toDateString(),
                'expiry_date' => now()->addMonth()->toDateString(),
                'is_published' => true,
            ],
            [
                'title' => 'System Maintenance Notice',
                'content' => 'Scheduled maintenance will occur this weekend. The HRIS may be unavailable from Saturday 10 PM to Sunday 2 AM. Please save your work accordingly.',
                'priority' => 'Urgent',
                'publish_date' => now()->toDateString(),
                'expiry_date' => now()->addWeek()->toDateString(),
                'is_published' => true,
            ],
        ];

        foreach ($announcements as $row) {
            Announcement::updateOrCreate(
                ['title' => $row['title']],
                array_merge($row, ['created_by' => $admin ? $admin->id : null])
            );
        }
    }
}
