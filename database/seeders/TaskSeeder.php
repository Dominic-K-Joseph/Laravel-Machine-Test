<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $admin = User::where('email', 'admin@test.com')->first();
        $user  = User::where('email', 'user@test.com')->first();

        $tasks = [
            [
                'title'       => 'Setup CI/CD Pipeline',
                'description' => 'Configure automated deployment pipeline using GitHub Actions.',
                'priority'    => 'high',
                'status'      => 'pending',
            ],
            [
                'title'       => 'Refactor Authentication Module',
                'description' => 'Clean up legacy auth code and implement proper token handling.',
                'priority'    => 'medium',
                'status'      => 'in_progress',
            ],
            [
                'title'       => 'Write API Documentation',
                'description' => 'Document all REST endpoints with request and response examples.',
                'priority'    => 'low',
                'status'      => 'completed',
            ],
            [
                'title'       => 'Database Query Optimization',
                'description' => 'Add indexes and optimize slow queries in reports module.',
                'priority'    => 'high',
                'status'      => 'pending',
            ],
            [
                'title'       => 'Implement Dark Mode UI',
                'description' => 'Add dark mode toggle and persist preference in user settings.',
                'priority'    => 'low',
                'status'      => 'pending',
            ],
            [
                'title'       => 'Fix Payment Gateway Bug',
                'description' => 'Resolve issue where duplicate transactions occur on timeout.',
                'priority'    => 'high',
                'status'      => 'in_progress',
            ],
            [
                'title'       => 'Update Dependencies',
                'description' => 'Upgrade all outdated composer and npm packages to latest stable.',
                'priority'    => 'medium',
                'status'      => 'pending',
            ],
        ];

        foreach ($tasks as $index => $task) {
            Task::create(array_merge($task, [
                'assigned_to' => $user->id,
                'created_by'  => $admin->id,
                'due_date'    => now()->addDays(($index + 1) * 3)->format('Y-m-d'),
            ]));
        }
    }
}

