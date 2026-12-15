<?php

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Opening the site shows the admin login page.
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
});

// Everything below needs a logged-in admin.
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('blogs', BlogController::class)->except('show');

        Route::resource('properties', PropertyController::class)->except('show');
        Route::patch('properties/{property}/approve', [PropertyController::class, 'approve'])->name('properties.approve');
        Route::patch('properties/{property}/reject', [PropertyController::class, 'reject'])->name('properties.reject');
    });
});
