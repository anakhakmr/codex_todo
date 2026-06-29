@php
    $persistedQuery = array_filter(
        request()->only(['q', 'status', 'priority']),
        fn ($value) => $value !== null && $value !== ''
    );
    $selectedCategory = old('category', $task->category ?? 'none');
    $selectedPriority = old('priority', $task->priority ?? 'medium');
    $selectedDueDate = old(
        'due_date',
        $task->due_date instanceof \Carbon\CarbonInterface
            ? $task->due_date->format('Y-m-d')
            : ($task->due_date ?? now()->toDateString())
    );
@endphp

<form
    method="POST"
    action="{{ $action }}"
    class="task-form-shell {{ $shellClass ?? '' }}"
    x-data="{ category: '{{ $selectedCategory }}', priority: '{{ $selectedPriority }}', dueDate: '{{ $selectedDueDate }}' }"
>
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="form-eyebrow">{{ $eyebrow ?? 'Task details' }}</div>

    <div class="form-heading-group">
        <h1 class="form-title">{!! $titleHtml !!}</h1>
        @if (! empty($subtitle))
            <p class="form-subtitle">{{ $subtitle }}</p>
        @endif
    </div>

    <label class="form-field">
        <span class="field-label">Task title</span>
        <input
            type="text"
            name="title"
            value="{{ old('title', $task->title ?? '') }}"
            class="field-input"
            placeholder="What needs to be done?"
            required
        >
        @error('title')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </label>

    <label class="form-field">
        <span class="field-label">Notes & details</span>
        <textarea
            name="notes"
            rows="4"
            class="field-input field-textarea"
            placeholder="Add context, links, or anything relevant..."
        >{{ old('notes', $task->notes ?? '') }}</textarea>
        @error('notes')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </label>

    <div class="form-field">
        <span class="field-label">Category</span>
        <div class="choice-grid">
            @foreach (\App\Models\Task::CATEGORY_META as $value => $meta)
                <button
                    type="button"
                    class="choice-pill"
                    :class="{ 'is-active': category === '{{ $value }}' }"
                    @click="category = '{{ $value }}'"
                >
                    {{ strtoupper($meta['label']) }}
                </button>
            @endforeach
        </div>
        <input type="hidden" name="category" x-model="category">
        @error('category')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <span class="field-label">Priority</span>
        <div class="choice-grid choice-grid--compact">
            @foreach (\App\Models\Task::PRIORITY_META as $value => $meta)
                <button
                    type="button"
                    class="choice-pill"
                    :class="{ 'is-active': priority === '{{ $value }}' }"
                    @click="priority = '{{ $value }}'"
                >
                    {{ strtoupper($meta['label']) }}
                </button>
            @endforeach
        </div>
        <input type="hidden" name="priority" x-model="priority">
        @error('priority')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <span class="field-label">Due date</span>
        <div class="date-row">
            <input type="date" name="due_date" x-model="dueDate" class="field-input field-input--date">
            <div class="date-shortcuts">
                <button type="button" class="choice-pill choice-pill--ghost" @click="dueDate = '{{ now()->toDateString() }}'">TODAY</button>
                <button type="button" class="choice-pill choice-pill--ghost" @click="dueDate = '{{ now()->addDay()->toDateString() }}'">TOMORROW</button>
                <button type="button" class="choice-pill choice-pill--ghost" @click="dueDate = '{{ now()->addWeek()->toDateString() }}'">NEXT WEEK</button>
            </div>
        </div>
        @error('due_date')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-actions">
        <a href="{{ $cancelUrl }}" class="button button--secondary">{{ $cancelLabel ?? 'Cancel' }}</a>
        <button type="submit" class="button button--primary">{{ $submitLabel }}</button>
    </div>

    @if (! empty($deleteAction))
        <div class="form-footer-link">
            <a href="{{ $deleteAction }}" class="delete-link">Delete this task</a>
        </div>
    @endif
</form>
