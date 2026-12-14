@extends('layouts.app')

@section('title', 'Faculty Dashboard')

@section('content')
    @php
        $events = collect(config('demo.events'));
        $approved = $events->where('status', 'Approved');
        $pending = $events->where('status', 'Pending');

        $totalCollected = $approved->sum('collected');
        $totalExpenses = $approved->sum('spent');
        $totalBalance = $approved->sum('balance');

        $months = config('demo.dashboard.months');
        $weights = config('demo.dashboard.funds.Faculty');
        $maxWeight = max($weights) ?: 1;
        $series = array_map(fn ($weight) => $totalCollected * ($weight / $maxWeight), $weights);

        $chartW = 520;
        $chartH = 150;
        $chartTop = 40;
        $maxSeries = max($series) ?: 1;
        $points = [];
        $count = count($series);
        foreach ($series as $index => $value) {
            $x = $count > 1 ? ($index * $chartW) / ($count - 1) : $chartW / 2;
            $y = $chartH - (($value / $maxSeries) * ($chartH - $chartTop));
            $points[] = [round($x, 1), round($y, 1)];
        }
        $line = collect($points)->map(fn ($point) => $point[0] . ',' . $point[1])->implode(' ');
        $area = '0,' . $chartH . ' ' . $line . ' ' . $chartW . ',' . $chartH;
        $lastPoint = end($points);
        $tooltipLeft = ($lastPoint[0] / $chartW) * 100;
        $tooltipTop = ($lastPoint[1] / $chartH) * 100;

        $focus = $approved->sortByDesc('collected')->first() ?? $events->first();
        $focusPct = ($focus['expected'] ?? 0) > 0
            ? min(100, (int) round(($focus['collected'] / $focus['expected']) * 100))
            : 0;
        $attending = $focus['attending'] ?? $focus['students'];
        $attendancePct = $focus['students'] > 0
            ? min(100, (int) round(($attending / $focus['students']) * 100))
            : 0;

        $upcoming = $events->sortBy('date')->take(3);
        $thumbs = [
            1 => 'event-foundation.svg',
            2 => 'event-science.svg',
            3 => 'event-intramurals.svg',
            4 => 'event-concert.svg',
        ];
        $activity = array_slice(config('demo.dashboard.activity'), 0, 3);
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            <div class="dash-stat">
                <div class="stat-icon"><i class="bi bi-calendar2-week"></i></div>
                <div class="dash-stat-body">
                    <span class="dash-stat-label">My Events</span>
                    <span class="dash-stat-value">{{ $events->count() }}</span>
                    <span class="dash-delta neutral"><i class="bi bi-arrow-up-right"></i> {{ $pending->count() }} pending</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="dash-stat">
                <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
                <div class="dash-stat-body">
                    <span class="dash-stat-label">Total Collected</span>
                    <span class="dash-stat-value">&#8369;{{ number_format($totalCollected) }}</span>
                    <span class="dash-delta"><i class="bi bi-arrow-up-right"></i> +8%</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="dash-stat">
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                <div class="dash-stat-body">
                    <span class="dash-stat-label">Total Expenses</span>
                    <span class="dash-stat-value">&#8369;{{ number_format($totalExpenses) }}</span>
                    <span class="dash-delta flat"><i class="bi bi-collection"></i> {{ $approved->count() }} events</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="dash-stat">
                <div class="stat-icon"><i class="bi bi-piggy-bank"></i></div>
                <div class="dash-stat-body">
                    <span class="dash-stat-label">Remaining Balance</span>
                    <span class="dash-stat-value">&#8369;{{ number_format($totalBalance) }}</span>
                    <span class="dash-delta"><i class="bi bi-arrow-up-right"></i> +12%</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-xl-7">
            <div class="dash-card h-100">
                <div class="dash-card-head">
                    <h2 class="dash-card-title"><i class="bi bi-megaphone"></i> Upcoming Events</h2>
                    <a class="dash-card-link" href="{{ route('faculty.events') }}">View All <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="dash-list">
                    @foreach ($upcoming as $event)
                        <div class="dash-event">
                            <img class="dash-event-thumb"
                                 src="{{ asset('img/' . ($thumbs[$event['id']] ?? 'event-foundation.svg')) }}"
                                 alt="">
                            <div class="flex-grow-1 min-w-0">
                                <h3 class="dash-event-title">{{ $event['title'] }}</h3>
                                <div class="dash-event-meta">
                                    {{ date('M d, Y', strtotime($event['date'])) }} &middot; {{ $event['venue'] }}
                                </div>
                            </div>
                            @if ($event['status'] === 'Pending')
                                <span class="badge-status pending">Planning</span>
                            @else
                                <span class="badge-status {{ strtolower($event['phase']) }}">{{ $event['phase'] }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="dash-card h-100">
                <div class="dash-card-head">
                    <h2 class="dash-card-title"><i class="bi bi-graph-up-arrow"></i> Funds Overview</h2>
                    <a class="dash-card-link" href="{{ route('faculty.contributions') }}">View Report <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="dash-funds-body">
                    <span class="dash-funds-label">Total Collected</span>
                    <div class="dash-funds-total">&#8369;{{ number_format($totalCollected) }}</div>
                    <div class="dash-funds-change"><i class="bi bi-arrow-up-right"></i> +8% <span>vs last month</span></div>

                    <div class="chart-wrap">
                        <svg class="funds-chart" viewBox="0 0 520 150" role="img" aria-label="Collected funds over the last four months">
                            <defs>
                                <linearGradient id="fundsFillFaculty" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#F08A24" stop-opacity=".32"/>
                                    <stop offset="100%" stop-color="#F08A24" stop-opacity="0"/>
                                </linearGradient>
                            </defs>
                            <polygon points="{{ $area }}" fill="url(#fundsFillFaculty)"/>
                            <polyline points="{{ $line }}" fill="none" stroke="#F08A24" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            @foreach ($points as $point)
                                <circle cx="{{ $point[0] }}" cy="{{ $point[1] }}" r="4.5" fill="#fff" stroke="#F08A24" stroke-width="3"/>
                            @endforeach
                        </svg>
                        <div class="chart-tooltip" style="left: {{ number_format($tooltipLeft, 2) }}%; top: {{ number_format($tooltipTop, 2) }}%;">
                            &#8369;{{ number_format($totalCollected) }}
                        </div>
                    </div>
                    <div class="chart-months">
                        @foreach ($months as $month)
                            <span>{{ $month }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-7">
            <div class="dash-card h-100">
                <div class="dash-card-head">
                    <h2 class="dash-card-title"><i class="bi bi-pie-chart"></i> Event Progress</h2>
                    <a class="dash-card-link" href="{{ route('faculty.event-details', ['event' => $focus['id']]) }}">View Details <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="progress-panel">
                    <div class="progress-ring" style="--p: {{ $focusPct }};">
                        <span>{{ $focusPct }}%</span>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <h3>{{ $focus['title'] }}</h3>
                        <div class="progress-meta">
                            <span>Collected</span>
                            <strong>&#8369;{{ number_format($focus['collected']) }} / &#8369;{{ number_format($focus['expected']) }}</strong>
                        </div>
                        <div class="progress" role="progressbar" aria-valuenow="{{ $focusPct }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: {{ $focusPct }}%;"></div>
                        </div>
                        <div class="progress-meta">
                            <span>Participants</span>
                            <strong>{{ $attending }} / {{ $focus['students'] }}</strong>
                        </div>
                        <div class="progress" role="progressbar" aria-valuenow="{{ $attendancePct }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar navy" style="width: {{ $attendancePct }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="dash-card h-100">
                <div class="dash-card-head">
                    <h2 class="dash-card-title"><i class="bi bi-activity"></i> Recent Activity</h2>
                    <a class="dash-card-link" href="{{ route('faculty.events') }}">See All <i class="bi bi-arrow-right"></i></a>
                </div>
                @foreach ($activity as $item)
                    <div class="activity-item">
                        <span class="activity-icon {{ $item['tone'] }}"><i class="bi {{ $item['icon'] }}"></i></span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="activity-text">
                                {{ $item['text'] }}
                                @if ($item['amount'])
                                    &mdash; <strong>{{ $item['amount'] }}</strong>
                                @endif
                            </div>
                            <div class="activity-time">{{ $item['time'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
