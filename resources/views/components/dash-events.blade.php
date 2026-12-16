@props([
    'events',
    'route',
    'showPlanning' => true,
])

@php
    $thumbs = \App\Support\Demo::thumbs();
@endphp

<div class="dash-card h-100">
    <div class="dash-card-head">
        <h2 class="dash-card-title"><i class="bi bi-megaphone"></i> Upcoming Events</h2>
        <a class="dash-card-link" href="{{ $route }}">View All <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="dash-list">
        @forelse ($events as $event)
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
                @if ($showPlanning && $event['status'] === 'Pending')
                    <span class="badge-status pending">Planning</span>
                @else
                    <span class="badge-status {{ strtolower($event['phase']) }}">{{ $event['phase'] }}</span>
                @endif
            </div>
        @empty
            <div class="empty-state">
                <i class="bi bi-calendar-x"></i>
                No upcoming events.
            </div>
        @endforelse
    </div>
</div>
