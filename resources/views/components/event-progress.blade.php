@props([
    'event',
    'route',
])

@php
    $progress = \App\Support\Demo::progressFor($event);
    $pct = (int) round($progress['funds']);
@endphp

<div class="dash-card h-100">
    <div class="dash-card-head">
        <h2 class="dash-card-title"><i class="bi bi-pie-chart"></i> Event Progress</h2>
        <a class="dash-card-link" href="{{ $route }}">View Details <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="progress-panel">
        <div class="progress-ring" style="--p: {{ $pct }};">
            <span>{{ $pct }}%</span>
        </div>
        <div class="flex-grow-1 min-w-0">
            <h3>{{ $event['title'] }}</h3>
            <div class="progress-meta">
                <span>Collected</span>
                <strong>{{ \App\Support\Demo::peso($event['collected']) }} / {{ \App\Support\Demo::peso($event['expected']) }}</strong>
            </div>
            <div class="progress" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar" style="width: {{ $pct }}%;"></div>
            </div>
            <div class="progress-meta">
                <span>Participants</span>
                <strong>{{ $progress['attending'] }} / {{ $event['students'] }}</strong>
            </div>
            <div class="progress" role="progressbar"
                 aria-valuenow="{{ (int) round($progress['attendance']) }}" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar navy" style="width: {{ $progress['attendance'] }}%;"></div>
            </div>
        </div>
    </div>
</div>
