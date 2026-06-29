<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_a_task(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => 'Prepare investor update',
            'notes' => 'Highlight revenue movement and next milestones.',
            'category' => 'work',
            'priority' => 'high',
            'due_date' => '2026-03-25',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'title' => 'Prepare investor update',
            'category' => 'work',
            'priority' => 'high',
            'is_completed' => false,
        ]);
    }

    public function test_user_can_update_a_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Old title',
            'category' => 'none',
            'priority' => 'low',
        ]);

        $response = $this->put(route('tasks.update', $task), [
            'title' => 'Polished title',
            'notes' => 'Updated notes',
            'category' => 'personal',
            'priority' => 'medium',
            'due_date' => '2026-03-28',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Polished title',
            'category' => 'personal',
            'priority' => 'medium',
        ]);
    }

    public function test_user_can_toggle_a_task_completion_state(): void
    {
        $task = Task::factory()->create(['is_completed' => false]);

        $this->patch(route('tasks.toggle', $task))
            ->assertRedirect();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'is_completed' => true,
        ]);
    }

    public function test_user_can_delete_a_task(): void
    {
        $task = Task::factory()->create();

        $this->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_task_form_validation_is_enforced(): void
    {
        $response = $this->from(route('tasks.create'))->post(route('tasks.store'), [
            'title' => '',
            'category' => 'unknown',
            'priority' => 'urgent',
            'due_date' => 'not-a-date',
        ]);

        $response
            ->assertRedirect(route('tasks.create'))
            ->assertSessionHasErrors(['title', 'category', 'priority', 'due_date']);
    }
}
