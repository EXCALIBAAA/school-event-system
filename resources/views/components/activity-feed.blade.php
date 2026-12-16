@props([
    'items',
    'route',
])

<div class="dash-card h-100">
    <div class="dash-card-head">
        <h2 class="dash-card-title"><i class="bi bi-activity"></i> Recent Activity</h2>
        <a class="dash-card-link" href="{{ $route }}">See All <i class="bi bi-arrow-right"></i></a>
    </div>
    @foreach ($items as $item)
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
