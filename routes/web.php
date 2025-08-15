<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => Inertia::render('Auth/Login'))->name('login');
});

Route::middleware([])->group(function () {
    Route::inertia('/dashboard', 'Dashboard')->name('dashboard');
    Route::inertia('/profile', 'Profile')->name('profile');
    Route::inertia('/skills', 'Skill/Index')->name('skills');
});
