@props([
    'role',
    'total',
    'title' => 'Funds Overview',
    'label' => 'Total Collected',
    'route',
    'routeLabel' => 'View Report',
    'ariaLabel' => 'Collected funds over the last four months',
])

@php
    $chart = \App\Support\Demo::fundsChart($role, (float) $total);
    $money = \App\Support\Demo::peso($total);
@endphp

<div class="dash-card h-100">
    <div class="dash-card-head">
        <h2 class="dash-card-title"><i class="bi bi-graph-up-arrow"></i> {{ $title }}</h2>
        <a class="dash-card-link" href="{{ $route }}">{{ $routeLabel }} <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="dash-funds-body">
        <span class="dash-funds-label">{{ $label }}</span>
        <div class="dash-funds-total">{{ $money }}</div>
        <div class="dash-funds-change"><i class="bi bi-arrow-up-right"></i> +8% <span>vs last month</span></div>

        <div class="chart-wrap">
            <svg class="funds-chart" viewBox="0 0 520 150" role="img" aria-label="{{ $ariaLabel }}">
                <defs>
                    <linearGradient id="{{ $chart['gradient'] }}" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="var(--vermilion)" stop-opacity=".26"/>
                        <stop offset="100%" stop-color="var(--vermilion)" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <polygon points="{{ $chart['area'] }}" fill="url(#{{ $chart['gradient'] }})"/>
                <polyline points="{{ $chart['line'] }}" fill="none" stroke="var(--vermilion)" stroke-width="3"
                          stroke-linecap="round" stroke-linejoin="round"/>
                @foreach ($chart['points'] as $point)
                    <circle cx="{{ $point[0] }}" cy="{{ $point[1] }}" r="4.5" fill="#fff"
                            stroke="var(--vermilion)" stroke-width="3"/>
                @endforeach
            </svg>
            <div class="chart-tooltip" style="left: {{ $chart['tooltipLeft'] }}%; top: {{ $chart['tooltipTop'] }}%;">
                {{ $money }}
            </div>
        </div>
        <div class="chart-months">
            @foreach ($chart['months'] as $month)
                <span>{{ $month }}</span>
            @endforeach
        </div>
    </div>
</div>
