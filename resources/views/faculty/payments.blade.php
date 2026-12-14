@extends('layouts.app')

@section('title', 'Faculty Payments')

@section('content')
    @php
        $payments = collect(config('demo.payments'));
        $events = collect(config('demo.events'))->keyBy('id');
        $verified = $payments->where('status', 'Verified')->sum('amount');
        $pending = $payments->where('status', 'Pending')->count();
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="page-title mb-1">Payments</h2>
            <p class="text-muted mb-0">Verify student contributions and keep the records accurate.</p>
        </div>
        <input class="form-control" style="max-width: 280px;" type="search"
               placeholder="Search student or reference..." data-filter="#payments-table" aria-label="Search payments">
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <span class="stat-label">Verified total</span>
                    <span class="stat-value" data-stat="verified-total" data-format="money">&#8369;{{ number_format($verified) }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <span class="stat-label">Pending payments</span>
                    <span class="stat-value" data-stat="pending-count">{{ $pending }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                <div>
                    <span class="stat-label">All records</span>
                    <span class="stat-value">{{ $payments->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">All payments</div>
        <div class="table-responsive">
            <table class="table" id="payments-table">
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
                            <td>&#8369;{{ number_format($payment['amount']) }}</td>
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
