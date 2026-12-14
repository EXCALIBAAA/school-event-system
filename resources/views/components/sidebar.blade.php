@php
    $navigation = [
        'Student' => [
            ['route' => 'student.dashboard', 'label' => 'Dashboard', 'icon' => 'bi-grid-1x2', 'pattern' => 'student.dashboard'],
            ['route' => 'student.events', 'label' => 'Events', 'icon' => 'bi-calendar-event', 'pattern' => 'student.event*'],
            ['route' => 'student.payments', 'label' => 'Payments', 'icon' => 'bi-cash-coin', 'pattern' => 'student.payments'],
            ['route' => 'student.payment-history', 'label' => 'Payment History', 'icon' => 'bi-clock-history', 'pattern' => 'student.payment-history'],
            ['route' => 'student.profile', 'label' => 'Profile', 'icon' => 'bi-person-circle', 'pattern' => 'student.profile'],
        ],
        'Faculty' => [
            ['route' => 'faculty.dashboard', 'label' => 'Dashboard', 'icon' => 'bi-grid-1x2', 'pattern' => 'faculty.dashboard'],
            ['route' => 'faculty.events', 'label' => 'Events', 'icon' => 'bi-calendar-event', 'pattern' => 'faculty.event*'],
            ['route' => 'faculty.contributions', 'label' => 'Contributions', 'icon' => 'bi-people', 'pattern' => 'faculty.contributions'],
            ['route' => 'faculty.payments', 'label' => 'Payments', 'icon' => 'bi-cash-coin', 'pattern' => 'faculty.payments'],
            ['route' => 'faculty.expenses', 'label' => 'Expenses', 'icon' => 'bi-receipt', 'pattern' => 'faculty.expenses'],
            ['route' => 'faculty.liquidation', 'label' => 'Liquidation Reports', 'icon' => 'bi-file-earmark-text', 'pattern' => 'faculty.liquidation'],
            ['route' => 'faculty.profile', 'label' => 'Profile', 'icon' => 'bi-person-circle', 'pattern' => 'faculty.profile'],
        ],
        'Administrator' => [
            ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'bi-grid-1x2', 'pattern' => 'admin.dashboard'],
            ['route' => 'admin.users', 'label' => 'User Management', 'icon' => 'bi-people-fill', 'pattern' => 'admin.users'],
            ['route' => 'admin.events', 'label' => 'Events', 'icon' => 'bi-calendar-event', 'pattern' => 'admin.events'],
            ['route' => 'admin.event-approvals', 'label' => 'Event Approvals', 'icon' => 'bi-check2-square', 'pattern' => 'admin.event-approvals'],
            ['route' => 'admin.payments', 'label' => 'Payments', 'icon' => 'bi-cash-coin', 'pattern' => 'admin.payments'],
            ['route' => 'admin.financial-reports', 'label' => 'Financial Reports', 'icon' => 'bi-graph-up', 'pattern' => 'admin.financial-reports'],
            ['route' => 'admin.liquidation-reviews', 'label' => 'Liquidation Reviews', 'icon' => 'bi-clipboard-check', 'pattern' => 'admin.liquidation-reviews'],
            ['route' => 'admin.announcements', 'label' => 'Announcements', 'icon' => 'bi-megaphone', 'pattern' => 'admin.announcements'],
            ['route' => 'admin.profile', 'label' => 'Profile', 'icon' => 'bi-person-circle', 'pattern' => 'admin.profile'],
        ],
    ];

    $links = $navigation[$currentRole] ?? $navigation['Student'];

    $editRoute = match ($currentRole) {
        'Faculty' => route('faculty.events.create'),
        'Administrator' => route('admin.event-approvals'),
        default => route('student.profile'),
    };

    $editLabel = match ($currentRole) {
        'Faculty' => 'Create',
        'Administrator' => 'Review',
        default => 'Edit',
    };

    $editIcon = match ($currentRole) {
        'Faculty' => 'bi-plus-lg',
        'Administrator' => 'bi-check2-square',
        default => 'bi-pencil-fill',
    };

    $roleShort = $currentRole === 'Administrator' ? 'Admin' : $currentRole;
@endphp

<aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="sidebar" aria-labelledby="sidebarTitle">
    <div class="offcanvas-header d-lg-none">
        <h2 class="offcanvas-title h5 text-white mb-0" id="sidebarTitle">EventFlow</h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body">
        <a class="brand" href="{{ route($links[0]['route']) }}">
            <span class="brand-mark"><i class="bi bi-calendar2-event-fill"></i></span>
            <span class="brand-text">
                <strong>EventFlow</strong>
                <span class="brand-meta">
                    <span data-field="profile-name">{{ $currentProfile['name'] }}</span>
                    <span class="brand-dot">&bull;</span>
                    <span class="brand-role">{{ $roleShort }}</span>
                </span>
            </span>
        </a>

        <nav class="nav flex-column sidebar-nav">
            @foreach ($links as $link)
                <a class="nav-link {{ request()->routeIs($link['pattern']) ? 'active' : '' }}"
                   href="{{ route($link['route']) }}"
                   @if (request()->routeIs($link['pattern'])) aria-current="page" @endif>
                    <i class="bi {{ $link['icon'] }}"></i>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="sidebar-art" aria-hidden="true">
            <i class="bi bi-megaphone-fill"></i>
        </div>

        <div class="sidebar-user">
            <a href="{{ route('login') }}" class="sidebar-logout">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>
    </div>

    <a class="sidebar-edit" href="{{ $editRoute }}">
        <i class="bi {{ $editIcon }}"></i> {{ $editLabel }}
    </a>
</aside>
