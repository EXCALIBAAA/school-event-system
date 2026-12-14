@extends('layouts.app')

@section('title', 'Contributions')

@section('content')
    @php
        $events = collect(config('demo.events'))->where('status', 'Approved');
        $payments = collect(config('demo.payments'));
        $students = collect(config('demo.users'))->where('role', 'Student');
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Contributions</h2>
        <p class="text-muted mb-0">Track how much each event has collected and who has already paid.</p>
    </div>

    @forelse ($events as $event)
        @php
            $paidNames = $payments->where('eventId', $event['id'])->where('status', 'Verified')->pluck('student');
            $progress = $event['expected'] > 0 ? min(100, ($event['collected'] / $event['expected']) * 100) : 0;
        @endphp

        <div class="card mb-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span>{{ $event['title'] }}</span>
                <span class="badge-status {{ strtolower($event['status']) }}">{{ $event['status'] }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-sm-4">
                        <span class="stat-label">Expected</span>
                        <strong class="d-block">&#8369;{{ number_format($event['expected']) }}</strong>
                    </div>
                    <div class="col-sm-4">
                        <span class="stat-label">Collected</span>
                        <strong class="d-block">&#8369;{{ number_format($event['collected']) }}</strong>
                    </div>
                    <div class="col-sm-4">
                        <span class="stat-label">Unpaid</span>
                        <strong class="d-block">&#8369;{{ number_format($event['unpaid']) }}</strong>
                    </div>
                </div>

                <div class="progress mb-3" role="progressbar"
                     aria-valuenow="{{ $event['collected'] }}" aria-valuemin="0" aria-valuemax="{{ max($event['expected'], 1) }}">
                    <div class="progress-bar" style="width: {{ $progress }}%;"></div>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr><th>Student</th><th>Contribution</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr>
                                    <td>{{ $student['name'] }}</td>
                                    <td>&#8369;{{ number_format($event['fee']) }}</td>
                                    <td>
                                        @if ($paidNames->contains($student['name']))
                                            <span class="badge-status paid">Paid</span>
                                        @else
                                            <span class="badge-status unpaid">Unpaid</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="card">
            <div class="empty-state">
                <i class="bi bi-people"></i>
                No approved events to track yet.
            </div>
        </div>
    @endforelse
@endsection
