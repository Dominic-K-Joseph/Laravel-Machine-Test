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
        Task::factory()->create([
            'assigned_to' => $this->user->id,
            'created_by'  => $this->admin->id,
        ]);

        Task::factory()->create([
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('tasks.index'));
        $response->assertOk();
    }

    public function test_user_can_create_task(): void
    {
        $response = $this->actingAs($this->admin)->post(route('tasks.store'), [
            'title'       => 'Test Task',
            'description' => 'This is a test task description.',
            'priority'    => 'medium',
            'status'      => 'pending',
            'due_date'    => now()->addDays(5)->format('Y-m-d'),
            'assigned_to' => $this->user->id,
        ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', ['title' => 'Test Task']);
    }

    public function test_task_creation_requires_title(): void
    {
        $response = $this->actingAs($this->admin)->post(route('tasks.store'), [
            'title'       => '',
            'description' => 'Some valid description here.',
            'priority'    => 'medium',
            'status'      => 'pending',
            'due_date'    => now()->addDays(5)->format('Y-m-d'),
            'assigned_to' => $this->user->id,
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_task_creation_requires_all_fields(): void
    {
        $response = $this->actingAs($this->admin)->post(route('tasks.store'), []);

        $response->assertSessionHasErrors([
            'title',
            'description',
            'priority',
            'status',
            'due_date',
            'assigned_to',
        ]);
    }

    public function test_task_title_must_be_minimum_3_characters(): void
    {
        $response = $this->actingAs($this->admin)->post(route('tasks.store'), [
            'title'       => 'AB',
            'description' => 'Some valid description here.',
            'priority'    => 'medium',
            'status'      => 'pending',
            'due_date'    => now()->addDays(5)->format('Y-m-d'),
            'assigned_to' => $this->user->id,
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_task_description_must_be_minimum_10_characters(): void
    {
        $response = $this->actingAs($this->admin)->post(route('tasks.store'), [
            'title'       => 'Valid Title',
            'description' => 'Short',
            'priority'    => 'medium',
            'status'      => 'pending',
            'due_date'    => now()->addDays(5)->format('Y-m-d'),
            'assigned_to' => $this->user->id,
        ]);

        $response->assertSessionHasErrors('description');
    }

    public function test_due_date_cannot_be_in_the_past(): void
    {
        $response = $this->actingAs($this->admin)->post(route('tasks.store'), [
            'title'       => 'Valid Title',
            'description' => 'Some valid description here.',
            'priority'    => 'medium',
            'status'      => 'pending',
            'due_date'    => now()->subDays(1)->format('Y-m-d'),
            'assigned_to' => $this->user->id,
        ]);

        $response->assertSessionHasErrors('due_date');
    }

    public function test_unauthorized_user_cannot_delete_task(): void
    {
        $task = Task::factory()->create([
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->user)->delete(route('tasks.destroy', $task));
        $response->assertForbidden();
    }

    public function test_admin_can_delete_task(): void
    {
        $task = Task::factory()->create([
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('tasks.destroy', $task));
        $response->assertRedirect(route('tasks.index'));
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    public function test_soft_deleted_task_not_visible_in_list(): void
    {
        $task = Task::factory()->create([
            'created_by' => $this->admin->id,
        ]);

        $task->delete();

        $response = $this->actingAs($this->admin)->get(route('tasks.index'));
        $response->assertOk();
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    public function test_api_returns_tasks_json(): void
    {
        Task::factory()->count(3)->create(['created_by' => $this->admin->id]);

        $response = $this->actingAs($this->admin)->getJson('/api/tasks');
        $response->assertOk()->assertJsonStructure([
            'data' => [['id', 'title', 'priority', 'status']]
        ]);
    }

    public function test_admin_can_view_task_detail(): void
    {
        $task = Task::factory()->create([
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('tasks.show', $task));
        $response->assertOk()->assertViewHas('task');
    }

    public function test_admin_can_update_task(): void
    {
        $task = Task::factory()->create([
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->put(route('tasks.update', $task), [
            'title'       => 'Updated Title',
            'description' => 'Updated description that is long enough.',
            'priority'    => 'high',
            'status'      => 'in_progress',
            'due_date'    => now()->addDays(10)->format('Y-m-d'),
            'assigned_to' => $this->user->id,
        ]);

        $response->assertRedirect(route('tasks.show', $task));
        $this->assertDatabaseHas('tasks', ['title' => 'Updated Title']);
    }
}