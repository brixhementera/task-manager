<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_correct_user_statistics(): void
    {
        $user = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $user->id,
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $user->id,
            'status' => 'todo',
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $user->id,
            'status' => 'done',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);

        $response->assertViewHas('projectsCount', 1);
        $response->assertViewHas('assignedTasksCount', 2);
        $response->assertViewHas('openTasksCount', 1);
    }
}