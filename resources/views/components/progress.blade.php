{{--
    A small Bootstrap progress bar, e.g. for "3 of 4 tasks completed".
    Usage: <x-progress :done="3" :total="4" />
--}}
@props(['done', 'total'])

@php
    $percent = $total > 0 ? round($done / $total * 100) : 0;
@endphp

<div class="d-flex align-items-center gap-2" title="{{ $done }} of {{ $total }} tasks completed">
    <div class="progress flex-grow-1" style="height: 8px; min-width: 80px;"
         role="progressbar" aria-label="Tasks completed"
         aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar bg-success" style="width: {{ $percent }}%"></div>
    </div>
    <small class="text-muted text-nowrap">{{ $done }}/{{ $total }}</small>
</div>
