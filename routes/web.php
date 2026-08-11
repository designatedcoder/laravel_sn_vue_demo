<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Social\CommentController;
use App\Http\Controllers\Social\FriendController;
use App\Http\Controllers\Social\MemberController;
use App\Http\Controllers\Social\PostController;
use App\Http\Controllers\Social\UserProfileController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', WelcomeController::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    /**
     * Invokables
     */
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('user/profile/{user:username}', UserProfileController::class)->name('profiles');
    Route::get('members', MemberController::class)->name('members');
    Route::post('/posts', PostController::class)->name('posts.store');
    Route::post('/comments/{post}', CommentController::class)->name('comments.store');

    /**
     * Groups
     */
    Route::prefix('friends')->name('friends.')->group(function() {
        Route::get('/', [FriendController::class, 'index'])->name('index');
    });
});

require __DIR__.'/settings.php';
