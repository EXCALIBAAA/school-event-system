@extends('layouts.app')

@section('title', 'Financial Reports')

@section('content')
    @php
        $events = collect(config('demo.events'));
        $approved = $events->where('status', 'Approved');
        $expected = $approved->sum('expected');
        $collected = $approved->sum('collected');
        $spent = $approved->sum('spent');
        $balance = $approved->sum('balance');
        $unpaid = $approved->sum('unpaid');
        $collectionRate = $expected > 0 ? min(100, ($collected / $expected) * 100) : 0;
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Financial Reports</h2>
        <p class="text-muted mb-0">Consolidated collections, expenses, and balances per event.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <div><span class="stat-label">Expected contributions</span><span class="stat-value">&#8369;{{ number_format($expected) }}</span></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                <div><span class="stat-label">Collected</span><span class="stat-value">&#8369;{{ number_format($collected) }}</span></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                <div><span class="stat-label">Total expenses</span><span class="stat-value">&#8369;{{ number_format($spent) }}</span></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
                <div><span class="stat-label">Remaining balance</span><span class="stat-value">&#8369;{{ number_format($balance) }}</span></div>
            </div>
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
                <span>&#8369;{{ number_format($collected) }} collected</span>
                <span>&#8369;{{ number_format($unpaid) }} still unpaid</span>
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
                            <td>&#8369;{{ number_format($event['expected']) }}</td>
                            <td>&#8369;{{ number_format($event['collected']) }}</td>
                            <td>&#8369;{{ number_format($event['unpaid']) }}</td>
                            <td>&#8369;{{ number_format($event['budget']) }}</td>
                            <td>
                                &#8369;{{ number_format($event['spent']) }}
                                @if ($event['spent'] > $event['budget'])
                                    <span class="badge-status rejected">Over budget</span>
                                @endif
                            </td>
                            <td><strong class="{{ $event['balance'] < 0 ? 'text-danger' : 'text-brand' }}">&#8369;{{ number_format($event['balance']) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
