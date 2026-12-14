@extends('layouts.app')

@section('title', 'Expenses')

@section('content')
    @php
        $events = collect(config('demo.events'))->where('status', 'Approved');
        $eventsById = $events->keyBy('id');
        $expenses = collect(config('demo.expenses'));
        $totalSpent = $expenses->sum('amount');
        $overBudget = $events->filter(fn ($event) => $event['spent'] > $event['budget'])->count();
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Expenses</h2>
        <p class="text-muted mb-0">Record event expenses and monitor spending against the budget.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                <div>
                    <span class="stat-label">Total expenses</span>
                    <span class="stat-value" data-stat="total-expenses" data-format="money">&#8369;{{ number_format($totalSpent) }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-list-check"></i></div>
                <div>
                    <span class="stat-label">Expense records</span>
                    <span class="stat-value" data-stat="expense-records">{{ $expenses->count() }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                <div>
                    <span class="stat-label">Events over budget</span>
                    <span class="stat-value">{{ $overBudget }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Expense records</span>
                    <input class="form-control form-control-sm" style="max-width: 200px;" type="search"
                           placeholder="Search..." data-filter="#expenses-table" aria-label="Search expenses">
                </div>
                <div class="table-responsive">
                    <table class="table" id="expenses-table">
                        <thead>
                            <tr>
                                <th>Event</th>
                                <th>Item</th>
                                <th>Category</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody id="expense-rows">
                            @forelse ($expenses as $expense)
                                <tr data-filter-item>
                                    <td>{{ $eventsById[$expense['eventId']]['title'] ?? 'Event #' . $expense['eventId'] }}</td>
                                    <td>
                                        {{ $expense['item'] }}
                                        <div class="event-meta">{{ date('M d, Y', strtotime($expense['date'])) }}</div>
                                    </td>
                                    <td>{{ $expense['category'] }}</td>
                                    <td class="text-end">&#8369;{{ number_format($expense['amount']) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4"><div class="empty-state"><i class="bi bi-receipt"></i>No expenses recorded.</div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">Record an expense</div>
                <div class="card-body">
                    <form data-action-form="record-expense">
                        <div class="mb-3">
                            <label class="form-label" for="expense-event">Event</label>
                            <select class="form-select" id="expense-event" name="event" required>
                                @foreach ($events as $event)
                                    <option value="{{ $event['id'] }}">{{ $event['title'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="expense-item">Item</label>
                            <input class="form-control" id="expense-item" name="item" type="text"
                                   placeholder="e.g. Sound system rental" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="expense-category">Category</label>
                            <select class="form-select" id="expense-category" name="category" required>
                                <option>Food</option>
                                <option>Equipment</option>
                                <option>Materials</option>
                                <option>Transportation</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="expense-amount">Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">&#8369;</span>
                                <input class="form-control" id="expense-amount" name="amount" type="number" min="1" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="expense-receipt">Receipt</label>
                            <input class="form-control" id="expense-receipt" name="receipt" type="file" accept="image/*,.pdf">
                            <div class="form-text">Demo only — the file is not uploaded.</div>
                        </div>

                        <button class="btn btn-brand w-100" type="submit">
                            <i class="bi bi-plus-lg"></i> Record expense
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
