@php
    $notes = collect(config('demo.notes'))
        ->filter(fn ($note) => in_array($note['to'], [$currentRole, 'All'], true))
        ->values();
@endphp

<div class="dropdown">
    <button class="btn btn-light position-relative" type="button"
            data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
        <i class="bi bi-bell"></i>
        @if ($notes->count())
            <span id="notification-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $notes->count() }}
            </span>
        @endif
    </button>

    <div class="dropdown-menu dropdown-menu-end p-2 notification-menu">
        <h6 class="dropdown-header">Notifications</h6>
        @forelse ($notes as $note)
            <div class="note-item">
                <i class="bi bi-dot"></i>
                <div>
                    <div>{{ $note['text'] }}</div>
                    <small class="text-muted">{{ $note['date'] ?? '' }}</small>
                </div>
            </div>
        @empty
            <div class="dropdown-item-text text-muted">No notifications.</div>
        @endforelse
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toast-container" style="z-index: 1090;"></div>
