<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        return view('tasks.index', $this->dashboardPayload($request));
    }

    public function create(): View
    {
        return view('tasks.create', [
            'task' => new Task([
                'category' => 'none',
                'priority' => 'medium',
                'due_date' => now()->toDateString(),
            ]),
        ]);
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        Task::create($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('status', 'Task saved.');
    }

    public function edit(Request $request, Task $task): View
    {
        return view('tasks.index', [
            ...$this->dashboardPayload($request),
            'editingTask' => $task,
            'deletingTask' => null,
        ]);
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $task->update($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('status', 'Task updated.');
    }

    public function confirmDelete(Request $request, Task $task): View
    {
        return view('tasks.index', [
            ...$this->dashboardPayload($request),
            'editingTask' => null,
            'deletingTask' => $task,
        ]);
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('status', 'Task deleted.');
    }

    public function toggle(Task $task): RedirectResponse
    {
        $task->update([
            'is_completed' => ! $task->is_completed,
        ]);

        return back()->with('status', $task->is_completed ? 'Task marked done.' : 'Task moved back to active.');
    }

    /**
     * @return array<string, mixed>
     */
    private function dashboardPayload(Request $request): array
    {
        $search = trim((string) $request->query('q', ''));
        $status = in_array($request->query('status'), ['all', 'active', 'done'], true)
            ? (string) $request->query('status')
            : 'all';
        $highPriorityOnly = $request->query('priority') === 'high';

        $tasks = Task::query()
            ->search($search)
            ->status($status)
            ->highPriority($highPriorityOnly)
            ->orderBy('is_completed')
            ->orderByRaw('case when due_date is null then 1 else 0 end')
            ->orderBy('due_date')
            ->latest('updated_at')
            ->get();

        $allTasks = Task::query()->get();

        return [
            'tasks' => $tasks,
            'stats' => [
                'total' => $allTasks->count(),
                'done' => $allTasks->where('is_completed', true)->count(),
                'remaining' => $allTasks->where('is_completed', false)->count(),
                'high_priority' => $allTasks->where('priority', 'high')->where('is_completed', false)->count(),
            ],
            'filters' => [
                'q' => $search,
                'status' => $status,
                'priority' => $highPriorityOnly ? 'high' : null,
            ],
            'displayDate' => now()->translatedFormat('l, d F Y'),
            'editingTask' => null,
            'deletingTask' => null,
            'taskModel' => new Task(),
        ];
    }
}
