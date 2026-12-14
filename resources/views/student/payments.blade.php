@extends('layouts.app')

@section('title', 'Student Payments')

@section('content')
    @php
        $profile = config('demo.profiles.Student');
        $events = collect(config('demo.events'))->keyBy('id');
        $approvedEvents = collect(config('demo.events'))->where('status', 'Approved');
        $myPayments = collect(config('demo.payments'))->where('student', $profile['name']);
        $verified = $myPayments->where('status', 'Verified')->sum('amount');
        $pending = $myPayments->where('status', 'Pending')->sum('amount');
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Payments</h2>
        <p class="text-muted mb-0">Submit your event contributions and track their status.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <span class="stat-label">Verified total</span>
                    <span class="stat-value">&#8369;{{ number_format($verified) }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <span class="stat-label">Pending total</span>
                    <span class="stat-value" data-stat="pending-total" data-format="money">&#8369;{{ number_format($pending) }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                <div>
                    <span class="stat-label">Payment records</span>
                    <span class="stat-value" data-stat="payment-records">{{ $myPayments->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">My payment records</div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Event</th>
                                <th>Reference</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="student-payments">
                            @forelse ($myPayments as $payment)
                                <tr>
                                    <td>{{ $events[$payment['eventId']]['title'] ?? 'Event #' . $payment['eventId'] }}</td>
                                    <td>{{ $payment['ref'] }}</td>
                                    <td>&#8369;{{ number_format($payment['amount']) }}</td>
                                    <td><span class="badge-status {{ strtolower($payment['status']) }}">{{ $payment['status'] }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state">
                                            <i class="bi bi-receipt"></i>
                                            No payments submitted yet.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">Submit a payment</div>
                <div class="card-body">
                    <form data-action-form="submit-payment">
                        <div class="mb-3">
                            <label class="form-label" for="payment-event">Event</label>
                            <select class="form-select" id="payment-event" name="event" required>
                                @foreach ($approvedEvents as $option)
                                    <option value="{{ $option['id'] }}">
                                        {{ $option['title'] }} — &#8369;{{ number_format($option['fee']) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="payment-amount">Amount</label>
                            <input class="form-control" id="payment-amount" name="amount" type="number" min="1"
                                   value="{{ $approvedEvents->first()['fee'] ?? 0 }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="payment-ref">Reference number</label>
                            <input class="form-control" id="payment-ref" name="reference" type="text"
                                   placeholder="GC-1234 or CASH-001" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="payment-proof">Proof of payment</label>
                            <input class="form-control" id="payment-proof" name="proof" type="file" accept="image/*,.pdf">
                            <div class="form-text">Demo only — the file is not uploaded.</div>
                        </div>

                        <button class="btn btn-brand w-100" type="submit">
                            <i class="bi bi-send"></i> Submit payment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
