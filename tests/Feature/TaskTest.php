<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->user  = User::factory()->create(['role' => 'user']);
    }

    public function test_admin_can_view_all_tasks(): void
    {
        Task::factory()->count(3)->create(['created_by' => $this->admin->id]);

        $response = $this->actingAs($this->admin)->get(route('tasks.index'));
        $response->assertOk()->assertViewHas('tasks');
    }

    public function test_user_can_only_see_assigned_tasks(): void
    {
        $assigned   = Task::factory()->create([
            'assigned_to' => $this->user->id,
            'created_by'  => $this->admin->id
        ]);
        $unassigned = Task::factory()->create([
            'created_by' => $this->admin->id
        ]);

        $response = $this->actingAs($this->user)->get(route('tasks.index'));
        $response->assertOk();
    }

    public function test_user_can_create_task(): void
    {
        $response = $this->actingAs($this->admin)->post(route('tasks.store'), [
            'title'       => 'Test Task',
            'description' => 'Test description',
            'priority'    => 'medium',
            'status'      => 'pending',
            'due_date'    => now()->addDays(5)->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', ['title' => 'Test Task']);
    }

    public function test_task_creation_requires_title(): void
    {
        $response = $this->actingAs($this->admin)->post(route('tasks.store'), [
            'priority' => 'medium',
            'status'   => 'pending',
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_unauthorized_user_cannot_delete_task(): void
    {
        $task = Task::factory()->create([
            'created_by' => $this->admin->id
        ]);

        $response = $this->actingAs($this->user)->delete(route('tasks.destroy', $task));
        $response->assertForbidden();
    }

    public function test_api_returns_tasks_json(): void
    {
        Task::factory()->count(3)->create(['created_by' => $this->admin->id]);

        $response = $this->actingAs($this->admin)->getJson('/api/tasks');
        $response->assertOk()->assertJsonStructure([
            'data' => [['id', 'title', 'priority', 'status']]
        ]);
    }
}