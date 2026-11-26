<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->middleware(['auth', 'verified']);

Route::middleware('auth')->prefix('profile')->group(function () {
    Route::get('/{user:username}', [ProfileController::class, 'show'])
        ->name('profile');


    Route::get('/{user:username}/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/{user:username}', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/{user:username}', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__ . '/auth.php';
