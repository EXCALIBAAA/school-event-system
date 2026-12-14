@extends('layouts.app')

@section('title', 'Admin Profile')

@section('content')
    @php
        $profile = config('demo.profiles.Administrator');
        $users = collect(config('demo.users'));
        $events = collect(config('demo.events'));
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Profile</h2>
        <p class="text-muted mb-0">Manage your administrator account information.</p>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center py-4">
                    <div class="avatar mx-auto mb-3" style="width: 72px; height: 72px; font-size: 28px;" data-field="avatar">
                        {{ strtoupper(substr($profile['name'], 0, 1)) }}
                    </div>
                    <h3 class="h5 mb-1" data-field="profile-name">{{ $profile['name'] }}</h3>
                    <p class="text-muted mb-2" data-field="profile-email">{{ $profile['email'] }}</p>
                    <span class="badge-status active">Administrator</span>
                    <hr>
                    <div class="d-flex justify-content-between text-start mb-1">
                        <span class="text-muted">Managed users</span>
                        <strong>{{ $users->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between text-start">
                        <span class="text-muted">Monitored events</span>
                        <strong>{{ $events->count() }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Account details</div>
                <div class="card-body">
                    <form data-action-form="update-profile">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="profile-name">Full name</label>
                                <input class="form-control" id="profile-name" name="name" type="text"
                                       value="{{ $profile['name'] }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="profile-email">Email address</label>
                                <input class="form-control" id="profile-email" name="email" type="email"
                                       value="{{ $profile['email'] }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="profile-role">Role</label>
                                <input class="form-control" id="profile-role" type="text" value="Administrator" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="profile-office">Office</label>
                                <input class="form-control" id="profile-office" name="office" type="text"
                                       value="Office of Student Affairs" placeholder="Office">
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button class="btn btn-brand" type="submit"><i class="bi bi-check2"></i> Save changes</button>
                            <button class="btn btn-light" type="reset">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
