@extends('layouts.app')

@section('title', 'Student Events')

@section('content')
    @php
        $events = \App\Support\Demo::approvedEvents();
        $profile = \App\Support\Demo::profile('Student');

        /*
         * Amount already settled per event, so a card never offers a payment
         * for a contribution that is already paid.
         */
        $settledByEvent = \App\Support\Demo::paymentsFor($profile['name'])
            ->whereIn('status', ['Verified', 'Pending'])
            ->groupBy('eventId')
            ->map(fn ($rows) => $rows->sum('amount'));
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="page-title mb-1">Events</h2>
            <p class="text-muted mb-0">Approved school events you can join and contribute to.</p>
        </div>
        <input class="form-control" style="max-width: 280px;" type="search"
               placeholder="Search events..." data-filter="#event-list" aria-label="Search events">
    </div>

    <div class="row g-3" id="event-list">
        @forelse ($events as $event)
            <div class="col-md-6 col-xl-4" data-filter-item>
                <div class="card event-card" data-event-scope="{{ $event['id'] }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge-status {{ strtolower($event['phase']) }}">{{ $event['phase'] }}</span>
                            <span class="event-meta">{{ date('M d, Y', strtotime($event['date'])) }}</span>
                        </div>

                        <h3 class="h5 mt-3 mb-1">{{ $event['title'] }}</h3>
                        <p class="event-meta mb-3">{{ $event['desc'] }}</p>

                        <div class="event-meta mb-3">
                            <div><i class="bi bi-geo-alt"></i> {{ $event['venue'] }}</div>
                            <div><i class="bi bi-cash"></i> {{ \App\Support\Demo::peso($event['fee']) }} per student</div>
                            <div><i class="bi bi-people"></i> {{ $event['students'] }} students expected</div>
                        </div>

                        <div class="mt-auto d-flex gap-2">
                            <a class="btn btn-sm btn-outline-secondary"
                               href="{{ route('student.event-details', ['event' => $event['id']]) }}">
                                Details
                            </a>
                            @php($remaining = max($event['fee'] - $settledByEvent->get($event['id'], 0), 0))
                            @if ($remaining > 0)
                                <button class="btn btn-sm btn-brand"
                                        data-action="pay-contribution"
                                        data-event="{{ $event['id'] }}"
                                        data-fee="{{ $remaining }}"
                                        data-title="{{ $event['title'] }}"
                                        data-confirm="Submit {{ \App\Support\Demo::peso($remaining) }} for {{ $event['title'] }}?">
                                    Pay {{ \App\Support\Demo::peso($remaining) }}
                                </button>
                            @else
                                <span class="btn btn-sm btn-light disabled" aria-disabled="true">
                                    <i class="bi bi-check2-circle"></i> Settled
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="empty-state">
                        <i class="bi bi-calendar-x"></i>
                        No approved events are available right now.
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
