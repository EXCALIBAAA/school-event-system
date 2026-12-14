<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication (prototype)
|--------------------------------------------------------------------------
| There is no real authentication yet, so the login page simply offers a
| demo role to continue with.
*/
Route::redirect('/', '/login');

Route::view('/login', 'auth.login')->name('login');

/*
|--------------------------------------------------------------------------
| Student routes
|--------------------------------------------------------------------------
*/
Route::prefix('student')->name('student.')->group(function () {
    Route::view('/dashboard', 'student.dashboard')->name('dashboard');
    Route::view('/events', 'student.events')->name('events');
    Route::view('/events/{event}', 'student.event-details')->name('event-details');
    Route::view('/payments', 'student.payments')->name('payments');
    Route::view('/payment-history', 'student.payment-history')->name('payment-history');
    Route::view('/profile', 'student.profile')->name('profile');
});

/*
|--------------------------------------------------------------------------
| Faculty routes
|--------------------------------------------------------------------------
| The static "create" route must be registered before the {event} route.
*/
Route::prefix('faculty')->name('faculty.')->group(function () {
    Route::view('/dashboard', 'faculty.dashboard')->name('dashboard');
    Route::view('/events', 'faculty.events')->name('events');
    Route::view('/events/create', 'faculty.create-event')->name('events.create');
    Route::view('/events/{event}', 'faculty.event-details')->name('event-details');
    Route::view('/contributions', 'faculty.contributions')->name('contributions');
    Route::view('/payments', 'faculty.payments')->name('payments');
    Route::view('/expenses', 'faculty.expenses')->name('expenses');
    Route::view('/liquidation', 'faculty.liquidation')->name('liquidation');
    Route::view('/profile', 'faculty.profile')->name('profile');
});

/*
|--------------------------------------------------------------------------
| Administrator routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('/users', 'admin.users')->name('users');
    Route::view('/events', 'admin.events')->name('events');
    Route::view('/event-approvals', 'admin.event-approvals')->name('event-approvals');
    Route::view('/payments', 'admin.payments')->name('payments');
    Route::view('/financial-reports', 'admin.financial-reports')->name('financial-reports');
    Route::view('/liquidation-reviews', 'admin.liquidation-reviews')->name('liquidation-reviews');
    Route::view('/announcements', 'admin.announcements')->name('announcements');
    Route::view('/profile', 'admin.profile')->name('profile');
});
