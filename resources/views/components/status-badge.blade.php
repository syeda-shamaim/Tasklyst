{{--
    Reusable Blade component that shows a coloured status badge.
    Usage: <x-status-badge :status="$task->status" />
--}}
@props(['status'])

@php
    $colors = [
        'pending' => 'secondary',
        'in_progress' => 'warning',
        'completed' => 'success',
    ];
@endphp

<span class="badge text-bg-{{ $colors[$status] ?? 'secondary' }}">
    {{ ucfirst(str_replace('_', ' ', $status)) }}
</span>
