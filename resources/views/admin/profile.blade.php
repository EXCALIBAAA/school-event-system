@extends('layouts.app')

@section('title', 'Admin Profile')

@section('content')
    @php
        $person = \App\Support\Demo::profile('Administrator');
        $stats = [
            ['label' => 'Managed users', 'value' => \App\Support\Demo::users()->count()],
            ['label' => 'Monitored events', 'value' => \App\Support\Demo::events()->count()],
        ];
        $fields = [
            ['name' => 'office', 'label' => 'Office', 'value' => $person['office'] ?? ''],
        ];
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Profile</h2>
        <p class="text-muted mb-0">Manage your administrator account information.</p>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <x-profile-card :person="$person" role="Administrator" :stats="$stats" />
        </div>

        <div class="col-lg-8">
            <x-profile-form :person="$person" role="Administrator" :fields="$fields" />
        </div>
    </div>
@endsection
