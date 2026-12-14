<?php

use App\Http\Controllers\Api\BlogController;
use Illuminate\Support\Facades\Route;

// Public, read-only endpoints for the React site (all under /api).
Route::get('/blogs', [BlogController::class, 'index'])->name('api.blogs.index');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('api.blogs.show');
