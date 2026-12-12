<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Models\Tag;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 3 users.
        $users = User::factory()->count(3)->create();

        // Set the first user as our test account.
        $users[0]->update([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        // Create exactly 5 tags.
        $tagNames = [
            'Development',
            'Design',
            'Testing',
            'Documentation',
            'Bug Fix',
        ];

        $tags = collect();

        foreach ($tagNames as $name) {
            $tags->push(Tag::create(['name' => $name]));
        }

        // Create 3 projects with random owners.
        $projects = collect();

        for ($i = 0; $i < 3; $i++) {
            $projects->push(
                Project::factory()->create([
                    'user_id' => $users->random()->id,
                ])
            );
        }

        // Create 5 tasks for each project.
        foreach ($projects as $project) {
            for ($i = 0; $i < 5; $i++) {
                $task = Task::factory()->create([
                    'project_id' => $project->id,
                    'assigned_to' => $users->random()->id,
                ]);

                // Attach 1 to 3 random tags.
                $randomTags = $tags->random(rand(1, 3))->pluck('id')->all();

                $task->tags()->attach($randomTags);
            }
        }
    }
}
