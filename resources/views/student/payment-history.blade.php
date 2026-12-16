@extends('layouts.app')

@section('title', 'Payment History')

@section('content')
    @php
        $profile = \App\Support\Demo::profile('Student');
        $events = \App\Support\Demo::events()->keyBy('id');
        $history = \App\Support\Demo::paymentsFor($profile['name']);

        $verified = $history->where('status', 'Verified')->sum('amount');
        $pending = $history->where('status', 'Pending')->count();
        $rejected = $history->where('status', 'Rejected')->count();
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Payment History</h2>
        <p class="text-muted mb-0">A record of every contribution you have submitted.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <x-stat-card label="Verified amount"
                         :value="\App\Support\Demo::peso($verified)"
                         icon="bi-check2-circle" />
        </div>
        <div class="col-sm-4">
            <x-stat-card label="Pending" :value="$pending" icon="bi-hourglass-split" />
        </div>
        <div class="col-sm-4">
            <x-stat-card label="Rejected" :value="$rejected" icon="bi-x-circle" />
        </div>
    </div>

    <div class="card">
        <div class="card-header">All payment records</div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Event</th>
                        <th>Reference</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($history as $payment)
                        <tr>
                            <td>{{ date('M d, Y', strtotime($payment['date'])) }}</td>
                            <td>{{ $events[$payment['eventId']]['title'] ?? 'Event #' . $payment['eventId'] }}</td>
                            <td>{{ $payment['ref'] }}</td>
                            <td>{{ \App\Support\Demo::peso($payment['amount']) }}</td>
                            <td><span class="badge-status {{ strtolower($payment['status']) }}">{{ $payment['status'] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-clock-history"></i>
                                    Your payment history is empty.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
