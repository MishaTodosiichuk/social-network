<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureOwnProfile;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/{user:username}', [ProfileController::class, 'show'])
            ->name('show');

        Route::middleware(EnsureOwnProfile::class)->group(function () {
            Route::post('/update-images', [ProfileController::class, 'updateImages'])->name('update.images');
            Route::patch('/', [ProfileController::class, 'update'])->name('update');
            Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
        });
    });

    Route::prefix('post')->name('post.')->group(function () {
        Route::post('/', [PostController::class, 'store'])->name('store');
        Route::patch('/{post:uuid}', [PostController::class, 'update'])->name('update');
        Route::delete('/{post:uuid}', [PostController::class, 'destroy'])->name('destroy');
        Route::post('/{post:uuid}/reaction', [PostController::class, 'reaction'])->name('reaction');
    });

    Route::prefix('comment')->name('comment.')->group(function () {
        Route::post('/', [CommentController::class, 'store'])->name('store');
        Route::patch('/{comment:uuid}', [CommentController::class, 'update'])->name('update');
        Route::delete('/{comment:uuid}', [CommentController::class, 'destroy'])->name('destroy');
    });
});

require __DIR__.'/auth.php';
