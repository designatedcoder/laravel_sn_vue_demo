<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Social\CommentController;
use App\Http\Controllers\Social\FriendController;
use App\Http\Controllers\Social\LikeController;
use App\Http\Controllers\Social\MemberController;
use App\Http\Controllers\Social\PostController;
use App\Http\Controllers\Social\RoomController;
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
        Route::post('/{user}', [FriendController::class, 'store'])->name('store');
        Route::patch('/{user}', [FriendController::class, 'update'])->name('update');
        Route::put('/{user}', [FriendController::class, 'edit'])->name('edit');
        Route::delete('/{user}', [FriendController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('post-like')->group(function() {
        Route::post('/{post}', [LikeController::class, 'likePost'])->name('likes.post');
        Route::patch('/{post}', [LikeController::class, 'dislikePost'])->name('dislikes.post');
    });

    Route::prefix('comment-like')->group(function() {
        Route::post('/{comment}', [LikeController::class, 'likeComment'])->name('likes.comment');
        Route::patch('/{comment}', [LikeController::class, 'dislikeComment'])->name('dislikes.comment');
    });

    Route::prefix('notifications')->name('notifications.')->group(function() {
        Route::post('/mark-one/{id}', [NotificationController::class, 'store'])->name('store');
        Route::patch('/mark-all', [NotificationController::class, 'update'])->name('update');
        Route::delete('/mark-delete/{id}', [NotificationController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('chat-rooms')->name('rooms.')->group(function() {
        Route::get('/', [RoomController::class, 'index'])->name('index');
        Route::get('/{room:slug}', [RoomController::class, 'show'])->name('show');
        Route::post('/{room:slug}/messages', [RoomController::class, 'store'])->name('store');
        Route::patch('/{room:slug}', [RoomController::class, 'update'])->name('update');
    });
});

require __DIR__.'/settings.php';
