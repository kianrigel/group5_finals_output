<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 100 users
        for ($i = 1; $i <= 100; $i++) {
            User::create([
                'name' => "User $i",
                'email' => "user$i@example.com",
                'password' => Hash::make('password'),
            ]);
        }

        echo "✓ 100 users created\n";

        // Create 50 projects
        for ($i = 1; $i <= 50; $i++) {
            Project::create([
                'name' => "Project $i",
                'description' => "This is the description for project $i",
                'user_id' => rand(1, 100),
            ]);
        }

        echo "✓ 50 projects created\n";

        // Create 1000 tasks
        $statuses = ['pending', 'in_progress', 'completed'];
        for ($i = 1; $i <= 1000; $i++) {
            Task::create([
                'title' => "Task $i",
                'description' => "This is the description for task $i",
                'status' => $statuses[array_rand($statuses)],
                'user_id' => rand(1, 100),
                'project_id' => rand(1, 50),
            ]);
        }

        echo "✓ 1000 tasks created\n";
    }
}