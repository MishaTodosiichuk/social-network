<?php

namespace App\Providers;

use App\Contracts\PasswordUpdateServiceInterface;
use App\Contracts\ProfileImageInterface;
use App\Contracts\ProfileUpdateServiceInterface;
use App\Contracts\UserPasswordRepositoryInterface;
use App\Contracts\UserProfileRepositoryInterface;
use App\Repositories\UserPasswordRepository;
use App\Repositories\UserProfileRepository;
use App\Services\Profile\PasswordUpdateService;
use App\Services\Profile\ProfileImageService;
use App\Services\Profile\ProfileUpdateService;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ProfileImageInterface::class, ProfileImageService::class);
        $this->app->bind(UserProfileRepositoryInterface::class, UserProfileRepository::class);
        $this->app->bind(ProfileUpdateServiceInterface::class, ProfileUpdateService::class);
        $this->app->bind(UserPasswordRepositoryInterface::class, UserPasswordRepository::class);
        $this->app->bind(PasswordUpdateServiceInterface::class, PasswordUpdateService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
