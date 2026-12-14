@extends('layouts.app')

@section('title', 'Event Details')

@section('content')
    @php
        $events = config('demo.events');
        $eventId = (int) ($event ?? 0);
        $current = collect($events)->firstWhere('id', $eventId) ?? $events[0];

        $payments = collect(config('demo.payments'))->where('eventId', $current['id']);
        $expenses = collect(config('demo.expenses'))->where('eventId', $current['id']);
    @endphp

    <div class="mb-3">
        <a class="text-decoration-none text-muted small" href="{{ route('faculty.events') }}">
            <i class="bi bi-arrow-left"></i> Back to events
        </a>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4" data-event-scope="{{ $current['id'] }}">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="page-title mb-0" data-field="title">{{ $current['title'] }}</h2>
                <span class="badge-status {{ strtolower($current['status']) }}">{{ $current['status'] }}</span>
                <span class="badge-status {{ strtolower($current['report']) }}">{{ $current['report'] }}</span>
            </div>
            <p class="text-muted mb-0">
                {{ date('M d, Y', strtotime($current['date'])) }} &middot; {{ $current['venue'] }}
            </p>
            <p class="text-muted mb-0 mt-1">
                <span data-field="fee">&#8369;{{ number_format($current['fee']) }} contribution</span> &middot;
                <span data-field="budget">&#8369;{{ number_format($current['budget']) }} budget</span>
            </p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary"
                    data-action="edit-event"
                    data-event="{{ $current['id'] }}"
                    data-title="{{ $current['title'] }}"
                    data-fee="{{ $current['fee'] }}"
                    data-budget="{{ $current['budget'] }}"
                    data-modal-form="edit-event"
                    data-modal-title="Edit {{ $current['title'] }}"
                    data-modal-confirm="Save changes">
                <i class="bi bi-pencil"></i> Edit
            </button>
            <a class="btn btn-brand" href="{{ route('faculty.liquidation') }}">
                <i class="bi bi-file-earmark-text"></i> Liquidation
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <div>
                    <span class="stat-label">Expected</span>
                    <span class="stat-value">&#8369;{{ number_format($current['expected']) }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <span class="stat-label">Collected</span>
                    <span class="stat-value">&#8369;{{ number_format($current['collected']) }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                <div>
                    <span class="stat-label">Spent</span>
                    <span class="stat-value">&#8369;{{ number_format($current['spent']) }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
                <div>
                    <span class="stat-label">Balance</span>
                    <span class="stat-value">&#8369;{{ number_format($current['balance']) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">Payments for this event</div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr><th>Student</th><th>Reference</th><th>Amount</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($payments as $payment)
                                <tr>
                                    <td>{{ $payment['student'] }}</td>
                                    <td>{{ $payment['ref'] }}</td>
                                    <td>&#8369;{{ number_format($payment['amount']) }}</td>
                                    <td><span class="badge-status {{ strtolower($payment['status']) }}">{{ $payment['status'] }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4"><div class="empty-state"><i class="bi bi-cash-coin"></i>No payments yet.</div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">Expenses for this event</div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr><th>Item</th><th>Category</th><th class="text-end">Amount</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($expenses as $expense)
                                <tr>
                                    <td>{{ $expense['item'] }}</td>
                                    <td>{{ $expense['category'] }}</td>
                                    <td class="text-end">&#8369;{{ number_format($expense['amount']) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3"><div class="empty-state"><i class="bi bi-receipt"></i>No expenses recorded.</div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
