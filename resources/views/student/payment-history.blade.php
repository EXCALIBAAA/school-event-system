@extends('layouts.app')

@section('title', 'Payment History')

@section('content')
    @php
        $profile = config('demo.profiles.Student');
        $events = collect(config('demo.events'))->keyBy('id');
        $history = collect(config('demo.payments'))->where('student', $profile['name']);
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
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <span class="stat-label">Verified amount</span>
                    <span class="stat-value">&#8369;{{ number_format($verified) }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <span class="stat-label">Pending</span>
                    <span class="stat-value">{{ $pending }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
                <div>
                    <span class="stat-label">Rejected</span>
                    <span class="stat-value">{{ $rejected }}</span>
                </div>
            </div>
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
                            <td>&#8369;{{ number_format($payment['amount']) }}</td>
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
