<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureOwnProfile;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->middleware(['auth', 'verified']);

Route::middleware('auth')->prefix('profile')->group(function () {
    Route::get('/{user:username}', [ProfileController::class, 'show'])
        ->name('profile');

    Route::middleware(EnsureOwnProfile::class)->group(function () {
        Route::post('/profile/update-images', [ProfileController::class, 'updateImages'])->name('profile.update.images');
    });
});

require __DIR__ . '/auth.php';
