@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
    @php
        $profile = \App\Support\Demo::profile('Student');
        $approved = \App\Support\Demo::approvedEvents();
        $payments = \App\Support\Demo::paymentsFor($profile['name']);

        $verified = $payments->where('status', 'Verified')->sum('amount');
        $pendingTotal = $payments->where('status', 'Pending')->sum('amount');
        $pendingCount = $payments->where('status', 'Pending')->count();
        $joined = $payments->pluck('eventId')->unique()->count();
        $totalContributed = $verified + $pendingTotal;

        $focus = \App\Support\Demo::focusEvent('Student');
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            <x-dash-stat label="Upcoming Events"
                         :value="$approved->count()"
                         icon="bi-calendar2-week"
                         delta="this term"
                         tone="neutral" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-dash-stat label="Verified Payments"
                         :value="\App\Support\Demo::peso($verified)"
                         icon="bi-check2-circle"
                         delta="on track"
                         value-class="text-positive" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-dash-stat label="Pending Payments"
                         :value="$pendingCount"
                         icon="bi-hourglass-split"
                         delta="awaiting review"
                         tone="flat"
                         delta-icon="bi-collection"
                         value-class="text-pending" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-dash-stat label="Events Joined"
                         :value="$joined"
                         icon="bi-people-fill"
                         delta="+1" />
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-xl-7">
            <x-dash-events :events="\App\Support\Demo::upcomingEvents(3, true)"
                           :route="route('student.events')"
                           :show-planning="false" />
        </div>
        <div class="col-xl-5">
            <x-funds-chart role="Student"
                           :total="$totalContributed"
                           title="My Contributions"
                           label="Total Contributed"
                           route-label="View Report"
                           aria-label="Contributions over the last four months"
                           :route="route('student.payment-history')" />
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-7">
            <x-event-progress :event="$focus"
                              :route="route('student.event-details', ['event' => $focus['id']])" />
        </div>
        <div class="col-xl-5">
            <x-activity-feed :items="\App\Support\Demo::activity(3)"
                             :route="route('student.payment-history')" />
        </div>
    </div>
@endsection
