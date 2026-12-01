@extends('layouts.app')

@section('title', $task->title)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.show', $task->project) }}">{{ $task->project->name }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $task->title }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $task->title }}</h1>
            <x-status-badge :status="$task->status" />
        </div>
        <div class="text-nowrap">
            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="d-inline"
                  onsubmit="return confirm('Delete this task? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Project</dt>
                        <dd class="col-sm-8"><a href="{{ route('projects.show', $task->project) }}">{{ $task->project->name }}</a></dd>

                        <dt class="col-sm-4">Due Date</dt>
                        <dd class="col-sm-8"><x-due-date :task="$task" /></dd>

                        <dt class="col-sm-4">Created</dt>
                        <dd class="col-sm-8">{{ $task->created_at->format('M d, Y') }}</dd>

                        <dt class="col-sm-4">Description</dt>
                        <dd class="col-sm-8 mb-0">{{ $task->description ?: 'No description.' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Assign / remove categories (many-to-many: attach / detach) --}}
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-white"><strong><i class="bi bi-tags"></i> Categories</strong></div>
                <ul class="list-group list-group-flush">
                    @forelse ($task->categories as $category)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="badge text-bg-info fs-6 fw-normal">{{ $category->name }}</span>
                            <form method="POST" action="{{ route('tasks.categories.destroy', [$task, $category]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove this category from the task">
                                    <i class="bi bi-x-lg"></i> Remove
                                </button>
                            </form>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">No categories yet. Choose one below to label this task.</li>
                    @endforelse
                </ul>

                @if ($availableCategories->isNotEmpty())
                    <div class="card-body border-top">
                        <form method="POST" action="{{ route('tasks.categories.store', $task) }}" class="d-flex gap-2">
                            @csrf
                            <select name="category_id" class="form-select form-select-sm @error('category_id') is-invalid @enderror">
                                @foreach ($availableCategories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary text-nowrap"><i class="bi bi-plus-lg"></i> Assign</button>
                        </form>
                        @error('category_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
