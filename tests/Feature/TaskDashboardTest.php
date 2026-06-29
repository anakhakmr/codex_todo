<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_loads_and_shows_tasks(): void
    {
        Task::factory()->create(['title' => 'Review morning correspondence']);
        Task::factory()->create(['title' => 'Prepare quarterly report draft']);

        $response = $this->get(route('tasks.index'));

        $response
            ->assertOk()
            ->assertSeeText('Review morning correspondence')
            ->assertSeeText('Prepare quarterly report draft');
    }

    public function test_dashboard_filters_active_and_done_tasks(): void
    {
        Task::factory()->create(['title' => 'Active task', 'is_completed' => false]);
        Task::factory()->completed()->create(['title' => 'Completed task']);

        $this->get(route('tasks.index', ['status' => 'active']))
            ->assertOk()
            ->assertSeeText('Active task')
            ->assertDontSeeText('Completed task');

        $this->get(route('tasks.index', ['status' => 'done']))
            ->assertOk()
            ->assertSeeText('Completed task')
            ->assertDontSeeText('Active task');
    }

    public function test_dashboard_filters_high_priority_tasks(): void
    {
        Task::factory()->create(['title' => 'Low priority', 'priority' => 'low']);
        Task::factory()->highPriority()->create(['title' => 'High priority']);

        $this->get(route('tasks.index', ['priority' => 'high']))
            ->assertOk()
            ->assertSeeText('High priority')
            ->assertDontSeeText('Low priority');
    }

    public function test_dashboard_supports_search(): void
    {
        Task::factory()->create(['title' => 'Prepare quarterly report draft']);
        Task::factory()->create(['title' => 'Evening walk in the park']);

        $this->get(route('tasks.index', ['q' => 'quarterly']))
            ->assertOk()
            ->assertSeeText('Prepare quarterly report draft')
            ->assertDontSeeText('Evening walk in the park');
    }

    public function test_dashboard_summary_counts_are_correct(): void
    {
        Task::factory()->count(2)->create(['is_completed' => false, 'priority' => 'low']);
        Task::factory()->completed()->create(['priority' => 'medium']);
        Task::factory()->highPriority()->count(2)->create(['is_completed' => false]);

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertViewHas('stats', function (array $stats): bool {
                return $stats['total'] === 5
                    && $stats['done'] === 1
                    && $stats['remaining'] === 4
                    && $stats['high_priority'] === 2;
            });
    }
}
