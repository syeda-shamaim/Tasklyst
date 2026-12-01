@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categories</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Category: {{ $category->name }}</h1>
        <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
    </div>

    <h2 class="h5 mb-2">My tasks in this category ({{ $tasks->count() }})</h2>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Project</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr>
                            <td><a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a></td>
                            <td>{{ $task->project->name }}</td>
                            <td><x-status-badge :status="$task->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">None of your tasks use this category.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
