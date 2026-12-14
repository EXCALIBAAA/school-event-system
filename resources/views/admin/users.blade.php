@extends('layouts.app')

@section('title', 'User Management')

@section('content')
    @php
        $users = collect(config('demo.users'));
        $students = $users->where('role', 'Student')->count();
        $faculty = $users->where('role', 'Faculty')->count();
        $admins = $users->where('role', 'Administrator')->count();
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">User Management</h2>
        <p class="text-muted mb-0">Create accounts and manage their access status.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-person-badge"></i></div>
                <div><span class="stat-label">Students</span><span class="stat-value" data-stat="count-student">{{ $students }}</span></div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-calendar2-check"></i></div>
                <div><span class="stat-label">Faculty</span><span class="stat-value" data-stat="count-faculty">{{ $faculty }}</span></div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-shield-check"></i></div>
                <div><span class="stat-label">Administrators</span><span class="stat-value" data-stat="count-administrator">{{ $admins }}</span></div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>All accounts</span>
                    <input class="form-control form-control-sm" style="max-width: 200px;" type="search"
                           placeholder="Search users..." data-filter="#users-table" aria-label="Search users">
                </div>
                <div class="table-responsive">
                    <table class="table" id="users-table">
                        <thead>
                            <tr><th>Name</th><th>Role</th><th>Status</th><th class="text-end">Action</th></tr>
                        </thead>
                        <tbody id="user-rows">
                            @foreach ($users as $user)
                                <tr data-filter-item data-user="{{ $user['id'] }}">
                                    <td>
                                        <strong>{{ $user['name'] }}</strong>
                                        <div class="event-meta">{{ $user['email'] }}</div>
                                    </td>
                                    <td>{{ $user['role'] }}</td>
                                    <td><span class="badge-status {{ strtolower($user['status']) }}">{{ $user['status'] }}</span></td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-secondary"
                                                data-action="toggle-user"
                                                data-user="{{ $user['id'] }}">
                                            {{ $user['status'] === 'Active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">Add an account</div>
                <div class="card-body">
                    <form data-action-form="create-user">
                        <div class="mb-3">
                            <label class="form-label" for="user-name">Full name</label>
                            <input class="form-control" id="user-name" name="name" type="text" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="user-email">Email address</label>
                            <input class="form-control" id="user-email" name="email" type="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="user-role">Role</label>
                            <select class="form-select" id="user-role" name="role" required>
                                <option>Student</option>
                                <option>Faculty</option>
                                <option>Administrator</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="user-temp-password">Temporary password</label>
                            <input class="form-control" id="user-temp-password" name="password" type="text"
                                   value="Welcome123" required>
                            <div class="form-text">The user should change this after first login.</div>
                        </div>
                        <button class="btn btn-brand w-100" type="submit">
                            <i class="bi bi-person-plus"></i> Create account
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
