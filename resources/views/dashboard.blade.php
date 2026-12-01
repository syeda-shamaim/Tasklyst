@extends('layouts.app')

@section('title', 'Dashboard')

@php
    $totalTasks = $pendingTasks + $inProgressTasks + $completedTasks;
@endphp

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Dashboard</h1>
            <p class="text-muted mb-0">Welcome, {{ auth()->user()->name }}.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('projects.create') }}" class="btn btn-outline-primary">
                <i class="bi bi-folder-plus"></i> New Project
            </a>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> New Task
            </a>
        </div>
    </div>

    {{-- Getting started checklist: only shown until the user has created a task --}}
    @if ($totalTasks === 0)
        <div class="card shadow-sm border-primary mb-4">
            <div class="card-body">
                <h2 class="h5"><i class="bi bi-rocket-takeoff text-primary"></i> Getting started</h2>
                <p class="text-muted">Follow these steps to set up your workspace:</p>

                <ol class="list-group list-group-numbered mb-0">
                    <li class="list-group-item d-flex align-items-center gap-2">
                        <span class="ms-1 me-auto">Complete your profile</span>
                        <span class="badge text-bg-success"><i class="bi bi-check-lg"></i> Done</span>
                    </li>
                    <li class="list-group-item d-flex align-items-center gap-2">
                        <span class="ms-1 me-auto">Create a project, for example "Website Redesign"</span>
                        @if ($totalProjects > 0)
                            <span class="badge text-bg-success"><i class="bi bi-check-lg"></i> Done</span>
                        @else
                            <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary">Create project</a>
                        @endif
                    </li>
                    <li class="list-group-item d-flex align-items-center gap-2">
                        <span class="ms-1 me-auto">Add tasks to your project and label them with categories</span>
                        @if ($totalProjects > 0)
                            <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">Add a task</a>
                        @else
                            <span class="text-muted small">Create a project first</span>
                        @endif
                    </li>
                </ol>
            </div>
        </div>
    @endif

    {{-- Project statistics. "stretched-link" makes the whole card clickable. --}}
    <h2 class="h6 text-uppercase text-muted">Projects</h2>
    <div class="row g-3 mb-4">
        <div class="col-4">
            <div class="card shadow-sm h-100">
                <div class="card-body p-2 p-sm-3">
                    <div class="text-muted small"><i class="bi bi-folder d-none d-sm-inline"></i> Total</div>
                    <div class="fs-3 fw-bold">{{ $totalProjects }}</div>
                    <a href="{{ route('projects.index') }}" class="stretched-link"><span class="visually-hidden">All projects</span></a>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card shadow-sm h-100">
                <div class="card-body p-2 p-sm-3">
                    <div class="text-muted small"><i class="bi bi-hourglass-split d-none d-sm-inline"></i> Pending</div>
                    <div class="fs-3 fw-bold text-secondary">{{ $pendingProjects }}</div>
                    <a href="{{ route('projects.index', ['status' => 'pending']) }}" class="stretched-link"><span class="visually-hidden">Pending projects</span></a>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card shadow-sm h-100">
                <div class="card-body p-2 p-sm-3">
                    <div class="text-muted small"><i class="bi bi-check-circle d-none d-sm-inline"></i> Completed</div>
                    <div class="fs-3 fw-bold text-success">{{ $completedProjects }}</div>
                    <a href="{{ route('projects.index', ['status' => 'completed']) }}" class="stretched-link"><span class="visually-hidden">Completed projects</span></a>
                </div>
            </div>
        </div>
    </div>

    {{-- Task statistics --}}
    <h2 class="h6 text-uppercase text-muted">Tasks</h2>
    <div class="row g-3 mb-4">
        <div class="col-4">
            <div class="card shadow-sm h-100">
                <div class="card-body p-2 p-sm-3">
                    <div class="text-muted small"><i class="bi bi-circle d-none d-sm-inline"></i> Pending</div>
                    <div class="fs-3 fw-bold text-secondary">{{ $pendingTasks }}</div>
                    <a href="{{ route('tasks.index', ['status' => 'pending']) }}" class="stretched-link"><span class="visually-hidden">Pending tasks</span></a>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card shadow-sm h-100">
                <div class="card-body p-2 p-sm-3">
                    <div class="text-muted small"><i class="bi bi-arrow-repeat d-none d-sm-inline"></i> In Progress</div>
                    <div class="fs-3 fw-bold text-warning">{{ $inProgressTasks }}</div>
                    <a href="{{ route('tasks.index', ['status' => 'in_progress']) }}" class="stretched-link"><span class="visually-hidden">Tasks in progress</span></a>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card shadow-sm h-100">
                <div class="card-body p-2 p-sm-3">
                    <div class="text-muted small"><i class="bi bi-check-circle d-none d-sm-inline"></i> Completed</div>
                    <div class="fs-3 fw-bold text-success">{{ $completedTasks }}</div>
                    <a href="{{ route('tasks.index', ['status' => 'completed']) }}" class="stretched-link"><span class="visually-hidden">Completed tasks</span></a>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent tasks --}}
    @if ($recentTasks->isNotEmpty())
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Recent Tasks</strong>
                <a href="{{ route('tasks.index') }}" class="small">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentTasks as $task)
                            <tr>
                                <td><a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a></td>
                                <td>{{ $task->project->name }}</td>
                                <td><x-status-badge :status="$task->status" /></td>
                                <td><x-due-date :task="$task" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
