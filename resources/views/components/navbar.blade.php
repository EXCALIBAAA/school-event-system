@php
    $isDashboard = request()->routeIs('*.dashboard');
    $firstName = explode(' ', trim($currentProfile['name']))[0];

    $taglines = [
        'Student' => "Here's what's happening with your events and contributions.",
        'Faculty' => "Here's what's happening with your events and finances.",
        'Administrator' => "Here's what's happening with your events and finances.",
    ];
@endphp

<nav class="navbar app-navbar px-3 px-lg-4 py-2 {{ $isDashboard ? 'is-dashboard' : '' }}">
    <div class="navbar-heading d-flex align-items-center gap-2">
        <button class="btn btn-light d-lg-none" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#sidebar"
                aria-controls="sidebar" aria-label="Toggle navigation">
            <i class="bi bi-list fs-5"></i>
        </button>

        <div>
            @if ($isDashboard)
                <h1 class="navbar-page-title">Welcome back, {{ $firstName }}!</h1>
                <p class="navbar-subtitle">{{ $taglines[$currentRole] ?? '' }}</p>
            @endif
        </div>
    </div>

    <div class="navbar-actions d-flex align-items-center gap-2">
        @include('components.notification')

        <div class="d-none d-sm-flex align-items-center gap-2 ps-2">
            <span class="avatar" data-field="avatar">{{ strtoupper(substr($currentProfile['name'], 0, 1)) }}</span>
            <div class="d-none d-md-block lh-sm">
                <strong class="d-block" data-field="profile-name">{{ $currentProfile['name'] }}</strong>
                <span class="navbar-role">{{ $currentRole }}</span>
            </div>
        </div>
    </div>
</nav>
