@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    @php
        $events = \App\Support\Demo::events();
        $approved = \App\Support\Demo::approvedEvents();
        $pending = \App\Support\Demo::pendingEvents();

        $totalFunds = $approved->sum('collected');
        $expected = $approved->sum('expected');
        $paidPct = (int) round(\App\Support\Demo::percent($totalFunds, $expected));
        $participants = $approved->sum('students');

        $focus = \App\Support\Demo::focusEvent('Administrator');
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            <x-dash-stat label="Total Events"
                         :value="$events->count()"
                         icon="bi-calendar2-week"
                         :delta="$pending->count() . ' pending'"
                         tone="neutral" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-dash-stat label="Total Funds"
                         :value="\App\Support\Demo::peso($totalFunds)"
                         icon="bi-wallet2"
                         delta="+8%"
                         value-class="text-accent" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-dash-stat label="Paid Contributions"
                         :value="$paidPct . '%'"
                         icon="bi-check2-circle"
                         :delta="$approved->count() . ' events'"
                         tone="flat"
                         delta-icon="bi-collection" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-dash-stat label="Total Participants"
                         :value="number_format($participants)"
                         icon="bi-people-fill"
                         delta="+12" />
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-xl-7">
            <x-dash-events :events="\App\Support\Demo::upcomingEvents(3)"
                           :route="route('admin.events')" />
        </div>
        <div class="col-xl-5">
            <x-funds-chart role="Administrator"
                           :total="$totalFunds"
                           :route="route('admin.financial-reports')" />
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-7">
            <x-event-progress :event="$focus"
                              :route="route('admin.events')" />
        </div>
        <div class="col-xl-5">
            <x-activity-feed :items="\App\Support\Demo::activity(3)"
                             :route="route('admin.announcements')" />
        </div>
    </div>
@endsection
