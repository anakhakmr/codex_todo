@extends('layouts.app', ['title' => 'Create Task'])

@section('header_link')
    <a href="{{ route('tasks.index') }}" class="back-link">← Back to tasks</a>
@endsection

@section('content')
    <section class="page-panel page-panel--form">
        @include('tasks.partials.form', [
            'task' => $task,
            'action' => route('tasks.store'),
            'titleHtml' => 'New <em>task</em>',
            'subtitle' => 'Capture the details before it slips away.',
            'submitLabel' => 'Save task →',
            'cancelUrl' => route('tasks.index'),
            'eyebrow' => 'Task details',
        ])
    </section>
@endsection
