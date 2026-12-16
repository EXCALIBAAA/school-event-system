@props([
    'person',
    'role',
    'stats' => [],
])

<div class="card">
    <div class="card-body text-center py-4">
        <div class="avatar mx-auto mb-3" style="width: 72px; height: 72px; font-size: 28px;" data-field="avatar">
            {{ strtoupper(substr($person['name'], 0, 1)) }}
        </div>
        <h3 class="h5 mb-1" data-field="profile-name">{{ $person['name'] }}</h3>
        <p class="text-muted mb-2" data-field="profile-email">{{ $person['email'] }}</p>
        <span class="badge-status active">{{ $role }}</span>
        <hr>
        @foreach ($stats as $stat)
            <div class="d-flex justify-content-between text-start {{ $loop->last ? '' : 'mb-1' }}">
                <span class="text-muted">{{ $stat['label'] }}</span>
                <strong>{{ $stat['value'] }}</strong>
            </div>
        @endforeach
    </div>
</div>
