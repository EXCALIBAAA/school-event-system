@extends('layouts.app')

@section('title', 'Payments')

@section('content')
    @php
        $payments = \App\Support\Demo::payments();
        $events = \App\Support\Demo::events()->keyBy('id');

        $verified = $payments->where('status', 'Verified')->sum('amount');
        $pending = $payments->where('status', 'Pending')->count();
        $studentsPaid = $payments->pluck('student')->unique()->count();
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="page-title mb-1">Payments</h2>
            <p class="text-muted mb-0">Review every contribution submitted across all events.</p>
        </div>
        <input class="form-control" style="max-width: 280px;" type="search"
               placeholder="Search student or reference..." data-filter="#admin-payments" aria-label="Search payments">
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <x-stat-card label="Verified total"
                         :value="\App\Support\Demo::peso($verified)"
                         icon="bi-check2-circle"
                         stat="verified-total"
                         format="money" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card label="Pending"
                         :value="$pending"
                         icon="bi-hourglass-split"
                         stat="pending-count" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card label="All records" :value="$payments->count()" icon="bi-receipt" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card label="Students who paid" :value="$studentsPaid" icon="bi-people" />
        </div>
    </div>

    <div class="card">
        <div class="card-header">All payment records</div>
        <div class="table-responsive">
            <table class="table" id="admin-payments">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Event</th>
                        <th>Reference</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr data-filter-item data-payment="{{ $payment['id'] }}">
                            <td>{{ $payment['student'] }}</td>
                            <td>{{ $events[$payment['eventId']]['title'] ?? 'Event #' . $payment['eventId'] }}</td>
                            <td>{{ $payment['ref'] }}</td>
                            <td>{{ \App\Support\Demo::peso($payment['amount']) }}</td>
                            <td>{{ date('M d, Y', strtotime($payment['date'])) }}</td>
                            <td><span class="badge-status {{ strtolower($payment['status']) }}">{{ $payment['status'] }}</span></td>
                            <td class="text-end" data-row-actions>
                                @if ($payment['status'] === 'Pending')
                                    <button class="btn btn-sm btn-brand"
                                            data-action="payment-status"
                                            data-payment="{{ $payment['id'] }}"
                                            data-amount="{{ $payment['amount'] }}"
                                            data-status="Verified"
                                            data-confirm="Verify this payment from {{ $payment['student'] }}?">Verify</button>
                                    <button class="btn btn-sm btn-outline-danger"
                                            data-action="payment-status"
                                            data-payment="{{ $payment['id'] }}"
                                            data-amount="{{ $payment['amount'] }}"
                                            data-status="Rejected"
                                            data-confirm="Reject this payment from {{ $payment['student'] }}?">Reject</button>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><i class="bi bi-cash-coin"></i>No payments yet.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
