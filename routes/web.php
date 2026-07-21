<?php

use App\Http\Controllers\Social\MemberController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', WelcomeController::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::get('members', MemberController::class)->name('members');
});

require __DIR__.'/settings.php';
