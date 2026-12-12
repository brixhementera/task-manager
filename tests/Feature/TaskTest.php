<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_owner_can_create_a_task(): void
    {
        $user = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->post(
            route('projects.tasks.store', $project),
            [
                'title' => 'Test Task',
                'description' => 'Task created during testing',
                'status' => 'todo',
                'priority' => 'high',
            ]
        );

        $response->assertRedirect(
            route('projects.tasks.index', $project)
        );

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'project_id' => $project->id,
        ]);
    }

    public function test_assigned_user_can_update_task_status(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $owner->id,
        ]);

        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
            'status' => 'todo',
        ]);

        $response = $this->actingAs($assignee)->patch(
            route('projects.tasks.updateStatus', [$project, $task]),
            [
                'status' => 'in_progress',
            ]
        );

        $response->assertRedirect(
            route('projects.tasks.show', [$project, $task])
        );

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_assigned_user_cannot_edit_full_task(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $owner->id,
        ]);

        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
        ]);

        $response = $this->actingAs($assignee)->get(
            route('projects.tasks.edit', [$project, $task])
        );

        $response->assertForbidden();
    }
}