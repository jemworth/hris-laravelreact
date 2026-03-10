<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\JobPosting;
use App\Models\Position;
use Illuminate\Database\Seeder;

/**
 * Seeds sample job postings.
 */
class JobPostingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $postings = [
            [
                'title' => 'Senior HR Officer',
                'department_code' => 'HR',
                'position_code' => 'HRO',
                'description' => 'We are looking for an experienced HR Officer to support our human resources operations.',
                'requirements' => "• Bachelor's degree in HR or related field\n• At least 3 years HR experience\n• Knowledge of labor laws",
                'salary_min' => 30000,
                'salary_max' => 40000,
                'employment_type' => 'Regular',
                'status' => 'Open',
                'openings' => 1,
            ],
            [
                'title' => 'Junior Accountant',
                'department_code' => 'FIN',
                'position_code' => 'ACC',
                'description' => 'Entry-level accounting position for fresh graduates.',
                'requirements' => "• Bachelor's degree in Accounting\n• CPA license preferred\n• Proficient in MS Excel",
                'salary_min' => 22000,
                'salary_max' => 28000,
                'employment_type' => 'Regular',
                'status' => 'Open',
                'openings' => 2,
            ],
            [
                'title' => 'Software Developer',
                'department_code' => 'IT',
                'position_code' => 'ITS',
                'description' => 'Join our IT team to develop and maintain business applications.',
                'requirements' => "• Bachelor's degree in Computer Science or related\n• Experience with PHP/Laravel or similar\n• Knowledge of MySQL",
                'salary_min' => 35000,
                'salary_max' => 50000,
                'employment_type' => 'Regular',
                'status' => 'Open',
                'openings' => 1,
            ],
            [
                'title' => 'Sales Representative',
                'department_code' => 'SM',
                'position_code' => 'SR',
                'description' => 'Drive sales and build client relationships.',
                'requirements' => "• Sales experience preferred\n• Excellent communication skills\n• Self-motivated",
                'salary_min' => 20000,
                'salary_max' => 25000,
                'employment_type' => 'Regular',
                'status' => 'Open',
                'openings' => 3,
            ],
        ];

        $postedAt = now()->toDateString();
        $closingDate = now()->addMonth()->toDateString();

        foreach ($postings as $row) {
            $dept = Department::where('code', $row['department_code'])->first();
            $pos = Position::where('code', $row['position_code'])->first();
            unset($row['department_code'], $row['position_code']);

            JobPosting::updateOrCreate(
                ['title' => $row['title']],
                array_merge($row, [
                    'department_id' => $dept ? $dept->id : null,
                    'position_id' => $pos ? $pos->id : null,
                    'posted_at' => $postedAt,
                    'closing_date' => $closingDate,
                ])
            );
        }
    }
}
