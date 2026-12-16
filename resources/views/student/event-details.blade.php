@extends('layouts.app')

@section('title', 'Event Details')

@section('content')
    @php
        $current = \App\Support\Demo::eventOrFail($event ?? null);

        $profile = \App\Support\Demo::profile('Student');
        $myPayments = \App\Support\Demo::payments()
            ->where('eventId', $current['id'])
            ->where('student', $profile['name']);

        $paid = $myPayments->where('status', 'Verified')->sum('amount');
        $pending = $myPayments->where('status', 'Pending')->sum('amount');
        $settled = $paid + $pending;
        $remaining = max($current['fee'] - $settled, 0);
        $paidPct = \App\Support\Demo::percent($settled, $current['fee']);
    @endphp

    <div class="mb-3">
        <a class="text-decoration-none text-muted small" href="{{ route('student.events') }}">
            <i class="bi bi-arrow-left"></i> Back to events
        </a>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="page-title mb-0">{{ $current['title'] }}</h2>
                <span class="badge-status {{ strtolower($current['status']) }}">{{ $current['status'] }}</span>
            </div>
            <p class="text-muted mb-0">{{ $current['desc'] }}</p>
        </div>

        @if ($remaining > 0)
            <button class="btn btn-brand"
                    data-action="pay-contribution"
                    data-event="{{ $current['id'] }}"
                    data-fee="{{ $remaining }}"
                    data-title="{{ $current['title'] }}"
                    data-confirm="Submit {{ \App\Support\Demo::peso($remaining) }} for {{ $current['title'] }}?">
                <i class="bi bi-cash-coin"></i> Pay {{ \App\Support\Demo::peso($remaining) }}
            </button>
        @else
            <span class="btn btn-light disabled" aria-disabled="true">
                <i class="bi bi-check2-circle"></i> Contribution settled
            </span>
        @endif
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6 col-xl-3">
            <x-stat-card label="Date"
                         :value="date('M d, Y', strtotime($current['date']))"
                         icon="bi-calendar-event"
                         value-class="fs-6" />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-stat-card label="Venue"
                         :value="$current['venue']"
                         icon="bi-geo-alt"
                         value-class="fs-6" />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-stat-card label="Contribution"
                         :value="\App\Support\Demo::peso($current['fee'])"
                         icon="bi-cash"
                         value-class="fs-6" />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-stat-card label="Students expected"
                         :value="$current['students']"
                         icon="bi-people"
                         value-class="fs-6" />
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">My contribution</div>
                <div class="card-body" data-event-scope="{{ $current['id'] }}" data-fee="{{ $current['fee'] }}">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Settled</span>
                        <strong data-field="settled">{{ \App\Support\Demo::peso($settled) }}</strong>
                    </div>
                    <div class="progress mb-3" role="progressbar" aria-label="Contribution progress"
                         aria-valuenow="{{ $settled }}" aria-valuemin="0" aria-valuemax="{{ $current['fee'] }}">
                        <div class="progress-bar" data-field="progress" style="width: {{ $paidPct }}%;"></div>
                    </div>

                    <div class="row text-center">
                        <div class="col-4">
                            <div class="stat-label">Verified</div>
                            <strong>{{ \App\Support\Demo::peso($paid) }}</strong>
                        </div>
                        <div class="col-4">
                            <div class="stat-label">Pending</div>
                            <strong data-field="pending">{{ \App\Support\Demo::peso($pending) }}</strong>
                        </div>
                        <div class="col-4">
                            <div class="stat-label">Remaining</div>
                            <strong data-field="remaining">{{ \App\Support\Demo::peso($remaining) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">My payment records</div>
                <div class="card-body">
                    @forelse ($myPayments as $payment)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <strong>{{ $payment['ref'] }}</strong>
                                <div class="event-meta">{{ date('M d, Y', strtotime($payment['date'])) }}</div>
                            </div>
                            <span class="badge-status {{ strtolower($payment['status']) }}">{{ $payment['status'] }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">You have not submitted a payment for this event yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
