@extends('layouts.app')

@section('title', 'Faculty Events')

@section('content')
    @php
        $profile = config('demo.profiles.Faculty');
        $initials = collect(explode(' ', $profile['name']))
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->implode('');
        $posts = collect(config('demo.events'))
            ->sortByDesc(fn ($event) => strtotime($event['postedAt']))
            ->values();
        $approvedCount = $posts->where('status', 'Approved')->count();
        $pendingCount = $posts->where('status', 'Pending')->count();
        $studentsInvolved = $posts->sum('students');
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Faculty Events</h2>
        <p class="text-muted mb-0">Share proposals and keep the whole faculty updated.</p>
    </div>

    <div class="feed-shell">
        <div class="feed-main">
            {{-- Post composer --}}
            <div class="card post-composer mb-4">
                <div class="card-body">
                    <div class="d-flex gap-3">
                        <div class="post-avatar">{{ $initials }}</div>
                        <div class="flex-grow-1">
                            <h2 class="h5 mb-1">Share a new school event</h2>
                            <p class="text-muted small mb-3">
                                Posting as <strong>{{ $profile['name'] }}</strong> (Faculty) &middot;
                                Proposals are sent to the Administrator for approval.
                            </p>
                            <a class="btn btn-brand" href="{{ route('faculty.events.create') }}">
                                <i class="bi bi-plus-lg"></i> Create proposal
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h5 mb-0">Event feed</h2>
                <input class="form-control form-control-sm" style="max-width: 240px;" type="search"
                       placeholder="Filter posts..." data-filter="#event-feed" aria-label="Filter posts">
            </div>

            {{-- Post feed --}}
            <div id="event-feed">
                @forelse ($posts as $post)
                    <article class="card post-card mb-4" data-filter-item data-post-id="{{ $post['id'] }}">
                        <div class="post-head">
                            <div class="post-avatar">{{ $initials }}</div>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <strong>{{ $post['author'] }}</strong>
                                    <span class="badge-status active">Faculty</span>
                                </div>
                                <div class="post-meta">{{ $post['postedAt'] }} &middot; School Events</div>
                            </div>
                            <div class="text-end">
                                <span class="badge-status {{ strtolower($post['status']) }}">{{ $post['status'] }}</span>
                                <span class="badge-status {{ strtolower($post['phase']) }}">{{ $post['phase'] }}</span>
                            </div>
                        </div>

                        <div class="post-cover post-cover-{{ $post['cover']['gradient'] }}">
                            <i class="bi {{ $post['cover']['icon'] }}"></i>
                            <div class="post-cover-text">
                                <span class="post-cover-kicker">School Event</span>
                                <h3 data-field="title">{{ $post['title'] }}</h3>
                            </div>
                        </div>

                        <div class="post-body">
                            <p class="mb-3" data-field="desc">{{ $post['desc'] }}</p>
                            <div class="post-chips">
                                <span class="post-chip"><i class="bi bi-calendar-event"></i>{{ date('M d, Y', strtotime($post['date'])) }}</span>
                                <span class="post-chip"><i class="bi bi-geo-alt"></i>{{ $post['venue'] }}</span>
                                <span class="post-chip"><i class="bi bi-people"></i>{{ $post['students'] }} students</span>
                                <span class="post-chip"><i class="bi bi-cash"></i><span data-field="fee">&#8369;{{ number_format($post['fee']) }} contribution</span></span>
                                <span class="post-chip"><i class="bi bi-wallet2"></i><span data-field="budget">&#8369;{{ number_format($post['budget']) }} budget</span></span>
                            </div>
                        </div>

                        <div class="post-actions">
                            <a class="post-action" href="{{ route('faculty.event-details', ['event' => $post['id']]) }}">
                                <i class="bi bi-box-arrow-up-right"></i> Details
                            </a>
                            <button class="post-action" type="button"
                                    data-action="edit-event"
                                    data-event="{{ $post['id'] }}"
                                    data-title="{{ $post['title'] }}"
                                    data-fee="{{ $post['fee'] }}"
                                    data-budget="{{ $post['budget'] }}"
                                    data-modal-form="edit-event"
                                    data-modal-title="Edit {{ $post['title'] }}"
                                    data-modal-confirm="Save changes">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                        </div>
                    </article>
                @empty
                    <div class="card">
                        <div class="empty-state">
                            <i class="bi bi-newspaper"></i>
                            No event posts yet. Use the composer above to publish the first one.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Right rail --}}
        <aside class="feed-rail">
            <div class="card">
                <div class="card-header">Quick actions</div>
                <div class="card-body d-grid gap-2">
                    <a class="btn btn-brand" href="{{ route('faculty.events.create') }}">
                        <i class="bi bi-plus-lg"></i> New proposal
                    </a>
                    <a class="btn btn-light" href="{{ route('faculty.contributions') }}">
                        <i class="bi bi-people"></i> Contributions
                    </a>
                    <a class="btn btn-light" href="{{ route('faculty.expenses') }}">
                        <i class="bi bi-receipt"></i> Expenses
                    </a>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">Feed summary</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Posts</span>
                        <strong>{{ $posts->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Approved</span>
                        <strong>{{ $approvedCount }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Awaiting approval</span>
                        <strong>{{ $pendingCount }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Students involved</span>
                        <strong>{{ number_format($studentsInvolved) }}</strong>
                    </div>
                </div>
            </div>
        </aside>
    </div>
@endsection
