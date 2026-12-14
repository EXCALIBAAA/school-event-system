@php
    $currentRole = request()->routeIs('student.*')
        ? 'Student'
        : (request()->routeIs('faculty.*') ? 'Faculty' : 'Administrator');
    $currentProfile = config('demo.profiles.' . $currentRole, ['name' => 'Guest', 'email' => '']);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="School Event Planning and Financial Management System">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="{{ request()->routeIs('*.dashboard') ? 'dashboard-page' : '' }}">
    <div class="app-shell">
        @include('components.sidebar')

        <div class="app-main">
            @include('components.navbar')

            <main class="app-content">
                @yield('content')
            </main>

            <footer class="app-footer">
                <span>&copy; {{ date('Y') }} {{ config('app.name') }}. Frontend prototype.</span>
            </footer>
        </div>
    </div>

    @include('components.modal')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
