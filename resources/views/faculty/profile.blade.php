@extends('layouts.app')

@section('title', 'Faculty Profile')

@section('content')
    @php
        $person = \App\Support\Demo::profile('Faculty');
        $stats = [
            ['label' => 'Events handled', 'value' => \App\Support\Demo::events()->count()],
        ];
        $fields = [
            ['name' => 'position', 'label' => 'Position', 'value' => $person['position'] ?? ''],
            ['name' => 'organization', 'label' => 'Organization', 'value' => $person['organization'] ?? '', 'col' => 'col-12'],
        ];
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Profile</h2>
        <p class="text-muted mb-0">Manage your faculty account information.</p>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <x-profile-card :person="$person" role="Faculty" :stats="$stats" />
        </div>

        <div class="col-lg-8">
            <x-profile-form :person="$person" role="Faculty" :fields="$fields" />
        </div>
    </div>
@endsection
