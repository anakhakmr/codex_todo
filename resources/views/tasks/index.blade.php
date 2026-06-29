@extends('layouts.app', ['title' => 'Tache Dashboard'])

@php
    $persistedQuery = array_filter(
        request()->only(['q', 'status', 'priority']),
        fn ($value) => $value !== null && $value !== ''
    );
@endphp

@section('header_link')
    <span class="date-stamp">{{ strtoupper($displayDate) }}</span>
@endsection

@section('content')
    <section class="hero-grid">
        <div>
            <p class="hero-kicker">A place for what matters</p>
            <h1 class="hero-title">Today's <em>{{ $editingTask ? 'tasks' : 'work,' }}</em><br>{{ $editingTask ? 'beautifully arranged.' : 'elegantly done.' }}</h1>
        </div>

        <form action="{{ route('tasks.index') }}" method="GET" class="search-panel">
            <label class="search-label" for="q">Search tasks</label>
            <div class="search-row">
                <input id="q" type="text" name="q" value="{{ $filters['q'] }}" class="search-input" placeholder="Search title or notes">
                @if ($filters['status'] !== 'all')
                    <input type="hidden" name="status" value="{{ $filters['status'] }}">
                @endif
                @if ($filters['priority'])
                    <input type="hidden" name="priority" value="{{ $filters['priority'] }}">
                @endif
                <button type="submit" class="button button--primary button--inline">Search</button>
            </div>
        </form>
    </section>

    @if (session('status'))
        <div class="flash-banner" x-data="{ open: true }" x-show="open">
            <span>{{ session('status') }}</span>
            <button type="button" class="flash-close" @click="open = false">×</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="flash-banner flash-banner--error">
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <section class="quick-create">
        <form action="{{ route('tasks.store') }}" method="POST" class="quick-create-form">
            @csrf
            <input type="text" name="title" class="quick-create-input" placeholder="Add a new task..." required>
            <select name="category" class="quick-create-select">
                @foreach (\App\Models\Task::CATEGORY_META as $value => $meta)
                    <option value="{{ $value }}">{{ strtoupper($meta['label']) }}</option>
                @endforeach
            </select>
            <input type="hidden" name="priority" value="medium">
            <button type="submit" class="button button--primary button--inline">+ Add</button>
        </form>

        <a href="{{ route('tasks.create') }}" class="text-link">Open full task editor</a>
    </section>

    <section class="stats-row">
        <article class="stat-card">
            <span class="stat-number">{{ $stats['total'] }}</span>
            <span class="stat-label">Total</span>
        </article>
        <article class="stat-card">
            <span class="stat-number">{{ $stats['done'] }}</span>
            <span class="stat-label">Done</span>
        </article>
        <article class="stat-card">
            <span class="stat-number">{{ $stats['remaining'] }}</span>
            <span class="stat-label">Remaining</span>
        </article>
        <article class="stat-card">
            <span class="stat-number">{{ $stats['high_priority'] }}</span>
            <span class="stat-label">High</span>
        </article>
    </section>

    <nav class="filter-row" aria-label="Task filters">
        <a href="{{ route('tasks.index', array_filter(['q' => $filters['q']])) }}" class="filter-link {{ $filters['status'] === 'all' && ! $filters['priority'] ? 'is-active' : '' }}">All</a>
        <a href="{{ route('tasks.index', array_filter(['q' => $filters['q'], 'status' => 'active'])) }}" class="filter-link {{ $filters['status'] === 'active' ? 'is-active' : '' }}">Active</a>
        <a href="{{ route('tasks.index', array_filter(['q' => $filters['q'], 'status' => 'done'])) }}" class="filter-link {{ $filters['status'] === 'done' ? 'is-active' : '' }}">Done</a>
        <a href="{{ route('tasks.index', array_filter(['q' => $filters['q'], 'priority' => 'high'])) }}" class="filter-link {{ $filters['priority'] === 'high' ? 'is-active' : '' }}">High priority</a>
    </nav>

    <section class="task-list-panel">
        <div class="task-list-header">
            <span>Tasks</span>
            <span>{{ $tasks->count() }} shown</span>
        </div>

        <div class="task-list">
            @forelse ($tasks as $task)
                @php
                    $categoryMeta = \App\Models\Task::CATEGORY_META[$task->category];
                    $priorityMeta = \App\Models\Task::PRIORITY_META[$task->priority];
                @endphp

                <article class="task-row {{ $task->is_completed ? 'is-complete' : '' }}">
                    <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="task-toggle" aria-label="{{ $task->is_completed ? 'Mark task active' : 'Mark task complete' }}">
                            @if ($task->is_completed)
                                ✓
                            @endif
                        </button>
                    </form>

                    <div class="task-copy">
                        <h2>{{ $task->title }}</h2>
                        @if ($task->notes)
                            <p>{{ $task->notes }}</p>
                        @endif
                    </div>

                    <div class="task-meta">
                        @if ($task->due_date)
                            <span class="task-date">{{ $task->due_date->format('d/m/Y') }}</span>
                        @endif
                        <span class="task-chip task-chip--{{ $categoryMeta['accent'] }}">{{ strtoupper($categoryMeta['label']) }}</span>
                        <span class="task-chip task-chip--{{ $priorityMeta['accent'] }}">{{ strtoupper($priorityMeta['label']) }}</span>
                    </div>

                    <div class="task-actions">
                        <a href="{{ route('tasks.edit', array_merge(['task' => $task], $persistedQuery)) }}" class="task-action-link">Edit</a>
                        <a href="{{ route('tasks.delete.confirm', array_merge(['task' => $task], $persistedQuery)) }}" class="task-action-link task-action-link--danger">Delete</a>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <p>No tasks match this view.</p>
                    <a href="{{ route('tasks.create') }}" class="text-link">Create a new task</a>
                </div>
            @endforelse
        </div>
    </section>
@endsection

@push('modals')
    @if ($editingTask)
        <div class="overlay-shell">
            <div class="overlay-backdrop"></div>
            <aside class="side-panel">
                <div class="side-panel-head">
                    <h2>Edit <em>task</em></h2>
                    <a href="{{ route('tasks.index', $persistedQuery) }}" class="side-close">×</a>
                </div>

                @include('tasks.partials.form', [
                    'task' => $editingTask,
                    'action' => route('tasks.update', $editingTask),
                    'method' => 'PUT',
                    'titleHtml' => 'Edit <em>task</em>',
                    'subtitle' => 'Refine the details and keep the day moving.',
                    'submitLabel' => 'Update task →',
                    'cancelUrl' => route('tasks.index', $persistedQuery),
                    'cancelLabel' => 'Discard',
                    'eyebrow' => 'Task details',
                    'shellClass' => 'task-form-shell--sidebar',
                    'deleteAction' => route('tasks.delete.confirm', array_merge(['task' => $editingTask], $persistedQuery)),
                ])
            </aside>
        </div>
    @endif

    @if ($deletingTask)
        <div class="overlay-shell">
            <div class="overlay-backdrop overlay-backdrop--dark"></div>
            <div class="confirm-modal">
                <h2>Delete <em>task?</em></h2>
                <p>This action is permanent and cannot be undone.</p>
                <div class="confirm-task">{{ $deletingTask->title }}</div>
                <div class="confirm-actions">
                    <a href="{{ route('tasks.index', $persistedQuery) }}" class="button button--secondary">Keep it</a>
                    <form action="{{ route('tasks.destroy', $deletingTask) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button button--danger">Delete →</button>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endpush
