@extends('layouts.app')

@section('title', 'Faculty Dashboard')

@section('content')
    @php
        $events = \App\Support\Demo::events();
        $approved = \App\Support\Demo::approvedEvents();
        $pending = \App\Support\Demo::pendingEvents();

        $totalCollected = $approved->sum('collected');
        $totalExpenses = $approved->sum('spent');
        $totalBalance = $approved->sum('balance');

        $focus = \App\Support\Demo::focusEvent('Faculty');
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            <x-dash-stat label="My Events"
                         :value="$events->count()"
                         icon="bi-calendar2-week"
                         :delta="$pending->count() . ' pending'"
                         tone="neutral" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-dash-stat label="Total Collected"
                         :value="\App\Support\Demo::peso($totalCollected)"
                         icon="bi-wallet2"
                         delta="+8%"
                         value-class="text-accent" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-dash-stat label="Total Expenses"
                         :value="\App\Support\Demo::peso($totalExpenses)"
                         icon="bi-receipt"
                         :delta="$approved->count() . ' events'"
                         tone="flat"
                         delta-icon="bi-collection" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-dash-stat label="Remaining Balance"
                         :value="\App\Support\Demo::peso($totalBalance)"
                         icon="bi-piggy-bank"
                         delta="+12%"
                         value-class="text-positive" />
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-xl-7">
            <x-dash-events :events="\App\Support\Demo::upcomingEvents(3)"
                           :route="route('faculty.events')" />
        </div>
        <div class="col-xl-5">
            <x-funds-chart role="Faculty"
                           :total="$totalCollected"
                           :route="route('faculty.contributions')" />
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-7">
            <x-event-progress :event="$focus"
                              :route="route('faculty.event-details', ['event' => $focus['id']])" />
        </div>
        <div class="col-xl-5">
            <x-activity-feed :items="\App\Support\Demo::activity(3)"
                             :route="route('faculty.events')" />
        </div>
    </div>
@endsection
