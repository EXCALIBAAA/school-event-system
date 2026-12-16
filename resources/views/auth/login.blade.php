<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="row g-0">
            <div class="col-lg-6 login-side d-flex flex-column">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <span class="brand-mark" style="width:34px;height:34px;font-size:16px;"><i class="bi bi-calendar2-event-fill"></i></span>
                    <span class="fw-semibold fs-5">EventFlow</span>
                </div>

                <h1>School Event Planning and Financial Management System</h1>
                <p class="mt-2 mb-4">
                    Plan events, track contributions, manage expenses, and review liquidation
                    reports in one place.
                </p>

                <div class="mt-auto small">
                    <div class="text-uppercase fw-bold mb-2" style="letter-spacing: .08em; opacity: .7;">Demo accounts</div>
                    <div class="d-flex justify-content-between border-bottom border-light border-opacity-25 py-1">
                        <span>Student</span><span>juan@example.com</span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom border-light border-opacity-25 py-1">
                        <span>Faculty</span><span>maria@example.com</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Administrator</span><span>admin@example.com</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 p-4 p-lg-5">
                <h2 class="page-title mb-1">Sign in</h2>
                <p class="text-muted mb-4">Choose a demo role to continue. No password is required at this stage.</p>

                <div class="d-grid gap-2">
                    <a class="role-card" href="{{ route('student.dashboard') }}">
                        <i class="bi bi-person-badge"></i>
                        <div>
                            <strong>Continue as Student</strong>
                            <span>View events, contributions, and payment history</span>
                        </div>
                        <i class="bi bi-arrow-right ms-auto"></i>
                    </a>

                    <a class="role-card" href="{{ route('faculty.dashboard') }}">
                        <i class="bi bi-calendar2-check"></i>
                        <div>
                            <strong>Continue as Faculty</strong>
                            <span>Manage events, contributions, expenses, and liquidation</span>
                        </div>
                        <i class="bi bi-arrow-right ms-auto"></i>
                    </a>

                    <a class="role-card" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-shield-check"></i>
                        <div>
                            <strong>Continue as Administrator</strong>
                            <span>Approve events, review reports, and manage accounts</span>
                        </div>
                        <i class="bi bi-arrow-right ms-auto"></i>
                    </a>
                </div>

                <p class="text-muted small mt-4 mb-0">
                    Frontend prototype — data is sample-only and resets when the page reloads.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
