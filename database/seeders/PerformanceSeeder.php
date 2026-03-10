<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\PerformanceGoal;
use App\Models\PerformanceReview;
use App\Models\PerformanceKpi;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeds sample performance goals and reviews.
 */
class PerformanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::limit(3)->get();
        $reviewer = User::first();

        foreach ($employees as $employee) {
            PerformanceGoal::firstOrCreate(
                ['employee_id' => $employee->id, 'title' => 'Complete project deliverables'],
                [
                    'description' => 'Deliver all assigned project tasks on time',
                    'target_date' => now()->addMonths(3),
                    'status' => 'In Progress',
                    'weight' => 30,
                ]
            );
            PerformanceGoal::firstOrCreate(
                ['employee_id' => $employee->id, 'title' => 'Improve team collaboration'],
                [
                    'description' => 'Participate in cross-functional initiatives',
                    'target_date' => now()->addMonths(6),
                    'status' => 'Pending',
                    'weight' => 20,
                ]
            );
        }

        $review = PerformanceReview::firstOrCreate(
            [
                'employee_id' => $employees->first()->id,
                'review_period' => now()->format('Y') . ' Q1',
            ],
            [
                'review_date' => now(),
                'reviewer_id' => optional($reviewer)->id,
                'overall_rating' => 4.2,
                'strengths' => 'Strong technical skills, good communication.',
                'improvements' => 'Time management could be improved.',
                'goals' => 'Complete certification, mentor junior staff.',
                'status' => 'Completed',
            ]
        );

        if ($review->kpis()->count() === 0) {
            $review->kpis()->createMany([
                ['name' => 'Task Completion Rate', 'target' => 95, 'actual' => 92, 'score' => 90],
                ['name' => 'Quality Score', 'target' => 4.5, 'actual' => 4.2, 'score' => 85],
                ['name' => 'Team Collaboration', 'target' => 4, 'actual' => 4.5, 'score' => 95],
            ]);
        }
    }
}
