@extends('layouts.app')

@section('title', 'Financial Reports')

@section('content')
    @php
        $approved = \App\Support\Demo::approvedEvents();

        $expected = $approved->sum('expected');
        $collected = $approved->sum('collected');
        $spent = $approved->sum('spent');
        $balance = $approved->sum('balance');
        $unpaid = $approved->sum('unpaid');
        $collectionRate = \App\Support\Demo::percent($collected, $expected);
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Financial Reports</h2>
        <p class="text-muted mb-0">Consolidated collections, expenses, and balances per event.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <x-stat-card label="Expected contributions"
                         :value="\App\Support\Demo::peso($expected)"
                         icon="bi-people" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card label="Collected"
                         :value="\App\Support\Demo::peso($collected)"
                         icon="bi-cash-stack" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card label="Total expenses"
                         :value="\App\Support\Demo::peso($spent)"
                         icon="bi-receipt" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card label="Remaining balance"
                         :value="\App\Support\Demo::peso($balance)"
                         icon="bi-wallet2" />
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Overall collection rate</div>
        <div class="card-body">
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Collected vs. expected</span>
                <strong>{{ number_format($collectionRate, 1) }}%</strong>
            </div>
            <div class="progress" role="progressbar" aria-valuenow="{{ $collected }}" aria-valuemin="0" aria-valuemax="{{ max($expected, 1) }}">
                <div class="progress-bar" style="width: {{ $collectionRate }}%;"></div>
            </div>
            <div class="d-flex justify-content-between mt-2 event-meta">
                <span>{{ \App\Support\Demo::peso($collected) }} collected</span>
                <span>{{ \App\Support\Demo::peso($unpaid) }} still unpaid</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Per-event financial report</div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Expected</th>
                        <th>Collected</th>
                        <th>Unpaid</th>
                        <th>Budget</th>
                        <th>Spent</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($approved as $event)
                        <tr>
                            <td><strong>{{ $event['title'] }}</strong></td>
                            <td>{{ \App\Support\Demo::peso($event['expected']) }}</td>
                            <td>{{ \App\Support\Demo::peso($event['collected']) }}</td>
                            <td>{{ \App\Support\Demo::peso($event['unpaid']) }}</td>
                            <td>{{ \App\Support\Demo::peso($event['budget']) }}</td>
                            <td>
                                <span class="text-accent">{{ \App\Support\Demo::peso($event['spent']) }}</span>
                                @if ($event['spent'] > $event['budget'])
                                    <span class="badge-status rejected">Over budget</span>
                                @endif
                            </td>
                            <td><strong class="{{ $event['balance'] < 0 ? 'text-negative' : 'text-positive' }}">{{ \App\Support\Demo::peso($event['balance']) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
