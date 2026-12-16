@extends('layouts.app')

@section('title', 'Event Details')

@section('content')
    @php
        $current = \App\Support\Demo::eventOrFail($event ?? null);

        $payments = \App\Support\Demo::payments()->where('eventId', $current['id']);
        $expenses = \App\Support\Demo::expenses()->where('eventId', $current['id']);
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
                <span data-field="fee">{{ \App\Support\Demo::peso($current['fee']) }} contribution</span> &middot;
                <span data-field="budget">{{ \App\Support\Demo::peso($current['budget']) }} budget</span>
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
            <x-stat-card label="Expected" :value="\App\Support\Demo::peso($current['expected'])" icon="bi-people" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card label="Collected" :value="\App\Support\Demo::peso($current['collected'])" icon="bi-cash-stack" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card label="Spent" :value="\App\Support\Demo::peso($current['spent'])" icon="bi-receipt" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card label="Balance" :value="\App\Support\Demo::peso($current['balance'])" icon="bi-wallet2" />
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
                                    <td>{{ \App\Support\Demo::peso($payment['amount']) }}</td>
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
                                    <td class="text-end">{{ \App\Support\Demo::peso($expense['amount']) }}</td>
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
