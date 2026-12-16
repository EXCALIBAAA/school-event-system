@extends('layouts.app')

@section('title', 'Events')

@section('content')
    @php
        $events = \App\Support\Demo::events();
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="page-title mb-1">Events</h2>
            <p class="text-muted mb-0">Every event registered in the system.</p>
        </div>
        <input class="form-control" style="max-width: 280px;" type="search"
               placeholder="Search events..." data-filter="#admin-events" aria-label="Search events">
    </div>

    <div class="card">
        <div class="card-header">All events</div>
        <div class="table-responsive">
            <table class="table" id="admin-events">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Phase</th>
                        <th>Collected</th>
                        <th>Spent</th>
                        <th>Report</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr data-filter-item>
                            <td>
                                <strong>{{ $event['title'] }}</strong>
                                <div class="event-meta">{{ $event['venue'] }}</div>
                            </td>
                            <td>{{ date('M d, Y', strtotime($event['date'])) }}</td>
                            <td><span class="badge-status {{ strtolower($event['status']) }}">{{ $event['status'] }}</span></td>
                            <td><span class="badge-status {{ strtolower($event['phase']) }}">{{ $event['phase'] }}</span></td>
                            <td>{{ \App\Support\Demo::peso($event['collected']) }}</td>
                            <td>{{ \App\Support\Demo::peso($event['spent']) }}</td>
                            <td><span class="badge-status {{ strtolower($event['report']) }}">{{ $event['report'] }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><i class="bi bi-calendar-x"></i>No events registered.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
