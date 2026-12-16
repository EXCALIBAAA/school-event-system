@extends('layouts.app')

@section('title', 'Student Profile')

@section('content')
    @php
        $person = \App\Support\Demo::profile('Student');
        $stats = [
            ['label' => 'Payment records', 'value' => \App\Support\Demo::paymentsFor($person['name'])->count()],
        ];
        $fields = [
            ['name' => 'section', 'label' => 'Section', 'value' => $person['section'] ?? ''],
        ];
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Profile</h2>
        <p class="text-muted mb-0">Manage your account information.</p>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <x-profile-card :person="$person" role="Student" :stats="$stats" />
        </div>

        <div class="col-lg-8">
            <x-profile-form :person="$person" role="Student" :fields="$fields" />
        </div>
    </div>
@endsection
