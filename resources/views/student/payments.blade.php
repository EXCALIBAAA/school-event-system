@extends('layouts.app')

@section('title', 'Student Payments')

@section('content')
    @php
        $profile = \App\Support\Demo::profile('Student');
        $events = \App\Support\Demo::events()->keyBy('id');
        $myPayments = \App\Support\Demo::paymentsFor($profile['name']);

        $verified = $myPayments->where('status', 'Verified')->sum('amount');
        $pending = $myPayments->where('status', 'Pending')->sum('amount');

        /*
         * Only events with money still outstanding can be paid. The remaining
         * amount is attached to every option so the form can never submit a
         * contribution larger than what is left to pay.
         */
        $payable = \App\Support\Demo::approvedEvents()
            ->map(function (array $event) use ($profile) {
                $settled = \App\Support\Demo::payments()
                    ->where('eventId', $event['id'])
                    ->where('student', $profile['name'])
                    ->whereIn('status', ['Verified', 'Pending'])
                    ->sum('amount');

                return [
                    'event' => $event,
                    'remaining' => max($event['fee'] - $settled, 0),
                ];
            })
            ->filter(fn (array $row) => $row['remaining'] > 0)
            ->values();
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Payments</h2>
        <p class="text-muted mb-0">Submit your event contributions and track their status.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <x-stat-card label="Verified total"
                         :value="\App\Support\Demo::peso($verified)"
                         icon="bi-check2-circle" />
        </div>
        <div class="col-sm-6 col-xl-4">
            <x-stat-card label="Pending total"
                         :value="\App\Support\Demo::peso($pending)"
                         icon="bi-hourglass-split"
                         stat="pending-total"
                         format="money" />
        </div>
        <div class="col-sm-6 col-xl-4">
            <x-stat-card label="Payment records"
                         :value="$myPayments->count()"
                         icon="bi-receipt"
                         stat="payment-records" />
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
                                    <td>{{ \App\Support\Demo::peso($payment['amount']) }}</td>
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
                    @if ($payable->isEmpty())
                        <div class="empty-state">
                            <i class="bi bi-check2-all"></i>
                            You have settled every approved event. Nothing else is due.
                        </div>
                    @else
                        <form data-action-form="submit-payment">
                            <div class="mb-3">
                                <label class="form-label" for="payment-event">Event</label>
                                <select class="form-select" id="payment-event" name="event" required>
                                    @foreach ($payable as $row)
                                        <option value="{{ $row['event']['id'] }}" data-fee="{{ $row['remaining'] }}">
                                            {{ $row['event']['title'] }} — {{ \App\Support\Demo::peso($row['remaining']) }} remaining
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="payment-amount">Amount</label>
                                <input class="form-control" id="payment-amount" name="amount" type="number" min="1"
                                       max="{{ $payable->first()['remaining'] }}"
                                       value="{{ $payable->first()['remaining'] }}" required>
                                <div class="form-text">The amount follows the selected event and cannot exceed what is left to pay.</div>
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
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
