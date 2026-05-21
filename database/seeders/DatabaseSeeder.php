<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $users = User::factory(2)->create();

        $projects = Project::factory(3)->make()->each(function (Project $project, int $index) use ($users): void {
            $project->owner_id = $users[$index % $users->count()]->id;
            $project->save();
        });

        Task::factory(fake()->numberBetween(5, 8))
            ->make()
            ->each(function (Task $task) use ($projects, $users): void {
                $task->project_id = $projects->random()->id;
                $task->assigned_to_id = $users->random()->id;
                $task->save();
            });
    }
}
