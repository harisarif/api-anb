<?php

use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\PropertySubmissionController;
use Illuminate\Support\Facades\Route;

// Public endpoints for the React site (all under /api).

// Blogs
Route::get('/blogs', [BlogController::class, 'index'])->name('api.blogs.index');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('api.blogs.show');

// Properties (published only)
Route::get('/properties', [PropertyController::class, 'index'])->name('api.properties.index');
Route::get('/properties/{slug}', [PropertyController::class, 'show'])->name('api.properties.show');

// "List your property" form — max 5 submissions per minute per visitor
Route::post('/property-submissions', [PropertySubmissionController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('api.property-submissions.store');
