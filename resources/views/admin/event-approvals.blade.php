@extends('layouts.app')

@section('title', 'Event Approvals')

@section('content')
    @php
        $events = \App\Support\Demo::events();
        $pending = \App\Support\Demo::pendingEvents();
        $reviewed = $events->whereIn('status', ['Approved', 'Rejected']);
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Event Approvals</h2>
        <p class="text-muted mb-0">Review proposals submitted by faculty.</p>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">Pending proposals (<span data-stat="pending-events">{{ $pending->count() }}</span>)</div>
                <div class="card-body">
                    @forelse ($pending as $event)
                        <div class="border rounded-3 p-3 mb-3" data-approval-card="{{ $event['id'] }}">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                                <div>
                                    <h3 class="h6 mb-1" data-field="title">{{ $event['title'] }}</h3>
                                    <div class="event-meta">
                                        {{ date('M d, Y', strtotime($event['date'])) }} &middot; {{ $event['venue'] }}
                                    </div>
                                </div>
                                <span class="badge-status pending">Pending</span>
                            </div>

                            <p class="small text-muted my-2">{{ $event['desc'] }}</p>

                            <div class="row g-2 mb-3">
                                <div class="col-4">
                                    <span class="stat-label">Budget</span>
                                    <strong class="d-block">{{ \App\Support\Demo::peso($event['budget']) }}</strong>
                                </div>
                                <div class="col-4">
                                    <span class="stat-label">Contribution</span>
                                    <strong class="d-block">{{ \App\Support\Demo::peso($event['fee']) }}</strong>
                                </div>
                                <div class="col-4">
                                    <span class="stat-label">Students</span>
                                    <strong class="d-block">{{ $event['students'] }}</strong>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-brand"
                                        data-action="decide-event"
                                        data-event="{{ $event['id'] }}"
                                        data-status="Approved"
                                        data-title="{{ $event['title'] }}"
                                        data-date="{{ date('M d, Y', strtotime($event['date'])) }}"
                                        data-confirm="Approve {{ $event['title'] }}?">
                                    <i class="bi bi-check2"></i> Approve
                                </button>
                                <button class="btn btn-sm btn-outline-danger"
                                        data-action="decide-event"
                                        data-event="{{ $event['id'] }}"
                                        data-status="Rejected"
                                        data-title="{{ $event['title'] }}"
                                        data-date="{{ date('M d, Y', strtotime($event['date'])) }}"
                                        data-confirm="Reject {{ $event['title'] }}?">
                                    <i class="bi bi-x-lg"></i> Reject
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="bi bi-check2-all"></i>
                            There are no proposals waiting for approval.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">Already reviewed</div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr><th>Event</th><th>Date</th><th>Status</th></tr>
                        </thead>
                        <tbody id="reviewed-rows">
                            @forelse ($reviewed as $event)
                                <tr>
                                    <td>{{ $event['title'] }}</td>
                                    <td>{{ date('M d, Y', strtotime($event['date'])) }}</td>
                                    <td><span class="badge-status {{ strtolower($event['status']) }}">{{ $event['status'] }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3"><div class="empty-state"><i class="bi bi-inbox"></i>Nothing reviewed yet.</div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
