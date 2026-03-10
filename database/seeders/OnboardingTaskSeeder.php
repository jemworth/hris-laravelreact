<?php

namespace Database\Seeders;

use App\Models\OnboardingTask;
use Illuminate\Database\Seeder;

/**
 * Seeds default onboarding task templates.
 */
class OnboardingTaskSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = [
            ['task' => 'Complete employment contract', 'sort_order' => 1],
            ['task' => 'Submit government IDs (SSS, PhilHealth, Pag-IBIG, TIN)', 'sort_order' => 2],
            ['task' => 'Attend orientation session', 'sort_order' => 3],
            ['task' => 'Set up workstation and system access', 'sort_order' => 4],
            ['task' => 'Meet with department head', 'sort_order' => 5],
        ];

        foreach ($tasks as $t) {
            OnboardingTask::updateOrCreate(
                ['task' => $t['task'], 'is_template' => true],
                ['sort_order' => $t['sort_order'], 'is_template' => true]
            );
        }
    }
}
