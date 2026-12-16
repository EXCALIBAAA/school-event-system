@extends('layouts.app')

@section('title', 'Liquidation Reports')

@section('content')
    @php
        $events = \App\Support\Demo::events();
        $expenses = \App\Support\Demo::expenses();
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Liquidation Reports</h2>
        <p class="text-muted mb-0">Submit the financial summary of each event for administrator review.</p>
    </div>

    <div class="row g-3">
        @forelse ($events as $event)
            @php
                $eventExpenses = $expenses->where('eventId', $event['id']);
            @endphp

            <div class="col-xl-6">
                <div class="card h-100" data-report-card="{{ $event['id'] }}">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span>{{ $event['title'] }}</span>
                        <span class="badge-status {{ strtolower($event['report']) }}">{{ $event['report'] }}</span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Total collections</span>
                            <strong>{{ \App\Support\Demo::peso($event['collected']) }}</strong>
                        </div>
                        @foreach ($eventExpenses as $expense)
                            <div class="d-flex justify-content-between py-1 border-bottom">
                                <span class="text-muted small">{{ $expense['item'] }}</span>
                                <span class="small">{{ \App\Support\Demo::peso($expense['amount']) }}</span>
                            </div>
                        @endforeach
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Total expenses</span>
                            <strong>{{ \App\Support\Demo::peso($event['spent']) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Remaining balance</span>
                            <strong class="text-accent">{{ \App\Support\Demo::peso($event['balance']) }}</strong>
                        </div>

                        @if ($event['report'] === 'Returned' && $event['remarks'])
                            <div class="alert alert-danger py-2 px-3 mt-3 mb-0 small">
                                <strong>Correction needed:</strong> {{ $event['remarks'] }}
                            </div>
                        @endif

                        <div class="mt-3 d-flex gap-2" data-report-actions>
                            @if (in_array($event['report'], ['Draft', 'Returned'], true))
                                <button class="btn btn-brand"
                                        data-action="submit-report"
                                        data-report="{{ $event['id'] }}"
                                        data-confirm="Submit this liquidation report for review?">
                                    <i class="bi bi-send"></i> Submit report
                                </button>
                            @elseif ($event['report'] === 'Submitted')
                                <span class="text-muted small"><i class="bi bi-hourglass-split"></i> Waiting for administrator review.</span>
                            @else
                                <span class="badge-status approved">Approved by administrator</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card"><div class="empty-state"><i class="bi bi-file-earmark-text"></i>No events to liquidate.</div></div>
            </div>
        @endforelse
    </div>
@endsection
