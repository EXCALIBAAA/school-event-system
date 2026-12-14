@extends('layouts.app')

@section('title', 'Event Details')

@section('content')
    @php
        $events = config('demo.events');
        $eventId = (int) ($event ?? 0);
        $current = collect($events)->firstWhere('id', $eventId) ?? $events[0];

        $profile = config('demo.profiles.Student');
        $myPayments = collect(config('demo.payments'))
            ->where('eventId', $current['id'])
            ->where('student', $profile['name']);
        $paid = $myPayments->where('status', 'Verified')->sum('amount');
        $pending = $myPayments->where('status', 'Pending')->sum('amount');
        $remaining = max($current['fee'] - $paid - $pending, 0);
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
        <button class="btn btn-brand"
                data-action="pay-contribution"
                data-event="{{ $current['id'] }}"
                data-fee="{{ $current['fee'] }}"
                data-title="{{ $current['title'] }}"
                data-confirm="Submit &#8369;{{ number_format($current['fee']) }} for {{ $current['title'] }}?">
            <i class="bi bi-cash-coin"></i> Pay contribution
        </button>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-calendar-event"></i></div>
                <div>
                    <span class="stat-label">Date</span>
                    <span class="stat-value fs-6">{{ date('M d, Y', strtotime($current['date'])) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-geo-alt"></i></div>
                <div>
                    <span class="stat-label">Venue</span>
                    <span class="stat-value fs-6">{{ $current['venue'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-cash"></i></div>
                <div>
                    <span class="stat-label">Contribution</span>
                    <span class="stat-value fs-6">&#8369;{{ number_format($current['fee']) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <div>
                    <span class="stat-label">Students expected</span>
                    <span class="stat-value fs-6">{{ $current['students'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">My contribution</div>
                <div class="card-body" data-event-scope="{{ $current['id'] }}">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Paid</span>
                        <strong data-field="paid">&#8369;{{ number_format($paid) }}</strong>
                    </div>
                    <div class="progress mb-3" role="progressbar" aria-label="Contribution progress"
                         aria-valuenow="{{ $paid }}" aria-valuemin="0" aria-valuemax="{{ $current['fee'] }}">
                        <div class="progress-bar" data-field="progress" style="width: {{ $current['fee'] > 0 ? min(100, ($paid / $current['fee']) * 100) : 0 }}%;"></div>
                    </div>

                    <div class="row text-center">
                        <div class="col-4">
                            <div class="stat-label">Verified</div>
                            <strong>&#8369;{{ number_format($paid) }}</strong>
                        </div>
                        <div class="col-4">
                            <div class="stat-label">Pending</div>
                            <strong data-field="pending">&#8369;{{ number_format($pending) }}</strong>
                        </div>
                        <div class="col-4">
                            <div class="stat-label">Remaining</div>
                            <strong data-field="remaining">&#8369;{{ number_format($remaining) }}</strong>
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
