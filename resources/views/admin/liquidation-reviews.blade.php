@extends('layouts.app')

@section('title', 'Liquidation Reviews')

@section('content')
    @php
        $events = \App\Support\Demo::events();
        $submitted = $events->where('report', 'Submitted');
        $history = $events->whereIn('report', ['Returned', 'Approved']);
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Liquidation Reviews</h2>
        <p class="text-muted mb-0">Check submitted liquidation reports before approving them.</p>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">Waiting for review (<span data-stat="review-pending">{{ $submitted->count() }}</span>)</div>
                <div class="card-body">
                    @forelse ($submitted as $event)
                        <div class="border rounded-3 p-3 mb-3" data-review-card="{{ $event['id'] }}">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                                <div>
                                    <h3 class="h6 mb-1" data-field="title">{{ $event['title'] }}</h3>
                                    <div class="event-meta">{{ date('M d, Y', strtotime($event['date'])) }}</div>
                                </div>
                                <span class="badge-status submitted">Submitted</span>
                            </div>

                            <div class="row g-2 my-3">
                                <div class="col-4">
                                    <span class="stat-label">Collections</span>
                                    <strong class="d-block">{{ \App\Support\Demo::peso($event['collected']) }}</strong>
                                </div>
                                <div class="col-4">
                                    <span class="stat-label">Expenses</span>
                                    <strong class="d-block">{{ \App\Support\Demo::peso($event['spent']) }}</strong>
                                </div>
                                <div class="col-4">
                                    <span class="stat-label">Balance</span>
                                    <strong class="d-block">{{ \App\Support\Demo::peso($event['balance']) }}</strong>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-brand"
                                        data-action="decide-liquidation"
                                        data-event="{{ $event['id'] }}"
                                        data-status="Approved"
                                        data-title="{{ $event['title'] }}"
                                        data-balance="{{ \App\Support\Demo::peso($event['balance']) }}"
                                        data-confirm="Approve this liquidation report?">
                                    <i class="bi bi-check2"></i> Approve
                                </button>
                                <button class="btn btn-sm btn-outline-danger"
                                        data-action="decide-liquidation"
                                        data-event="{{ $event['id'] }}"
                                        data-status="Returned"
                                        data-title="{{ $event['title'] }}"
                                        data-balance="{{ \App\Support\Demo::peso($event['balance']) }}"
                                        data-confirm="Return this report to the faculty?">
                                    <i class="bi bi-arrow-return-left"></i> Return
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="bi bi-clipboard-check"></i>
                            No liquidation reports are waiting for review.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">Review history</div>
                <div class="card-body" id="review-history">
                    @forelse ($history as $event)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <strong class="d-block">{{ $event['title'] }}</strong>
                                <small class="text-muted">Balance {{ \App\Support\Demo::peso($event['balance']) }}</small>
                            </div>
                            <span class="badge-status {{ strtolower($event['report']) }}">{{ $event['report'] }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No reviewed reports yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
