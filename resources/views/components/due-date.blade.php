{{--
    Shows a task's due date. Overdue tasks are shown in red with an "Overdue" badge.
    Usage: <x-due-date :task="$task" />
--}}
@props(['task'])

@if ($task->due_date)
    <span class="text-nowrap {{ $task->isOverdue() ? 'text-danger fw-semibold' : '' }}">
        {{ $task->due_date->format('M d, Y') }}
    </span>
    @if ($task->isOverdue())
        <span class="badge text-bg-danger">Overdue</span>
    @endif
@else
    <span class="text-muted">-</span>
@endif
