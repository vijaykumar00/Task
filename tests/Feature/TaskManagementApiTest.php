<?php

namespace Tests\Feature;

use App\Events\TaskStatusUpdated;
use App\Jobs\ProcessTaskReport;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskManagementApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_a_project(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/projects', [
            'title' => 'Website Revamp',
            'description' => 'Rebuild the landing page.',
        ]);

        $response->assertCreated()
            ->assertJsonPath('title', 'Website Revamp')
            ->assertJsonPath('owner_id', $user->id);

        $this->assertDatabaseHas('projects', [
            'title' => 'Website Revamp',
            'owner_id' => $user->id,
        ]);
    }

    public function test_non_owner_cannot_delete_a_project(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $project = Project::factory()->create(['owner_id' => $owner->id]);

        Sanctum::actingAs($intruder);

        $this->deleteJson("/api/projects/{$project->id}")
            ->assertForbidden();
    }

    public function test_task_creation_fails_with_invalid_data(): void
    {
        $owner = User::factory()->create();
        $project = Project::factory()->create(['owner_id' => $owner->id]);

        Sanctum::actingAs($owner);

        $response = $this->postJson('/api/tasks', [
            'title' => '',
            'priority' => 'urgent',
            'project_id' => $project->id,
            'due_date' => now()->subDay()->toDateString(),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'priority', 'due_date']);
    }

    public function test_completing_a_task_dispatches_the_status_updated_event(): void
    {
        Event::fake();

        $owner = User::factory()->create();
        $task = Task::factory()->create([
            'project_id' => Project::factory()->create(['owner_id' => $owner->id])->id,
            'assigned_to_id' => $owner->id,
            'status' => 'in_progress',
        ]);

        Sanctum::actingAs($owner);

        $this->patchJson("/api/tasks/{$task->id}", [
            'status' => 'completed',
        ])->assertOk();

        Event::assertDispatched(TaskStatusUpdated::class);
    }

    public function test_project_show_with_report_flag_queues_the_report_job(): void
    {
        Queue::fake();

        $owner = User::factory()->create();
        $project = Project::factory()->create(['owner_id' => $owner->id]);

        Sanctum::actingAs($owner);

        $this->getJson("/api/projects/{$project->id}?report=1")
            ->assertOk();

        Queue::assertPushed(ProcessTaskReport::class);
    }
}
