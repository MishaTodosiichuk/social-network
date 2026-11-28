<?php

namespace App\Providers;

use App\Contracts\CreatePostProxyInterface;
use App\Contracts\GroupRepositoryInterface;
use App\Contracts\PasswordUpdateServiceInterface;
use App\Contracts\PostAttachmentRepositoryInterface;
use App\Contracts\PostAttachmentServiceInterface;
use App\Contracts\PostRepositoryInterface;
use App\Contracts\PostServiceInterface;
use App\Contracts\ProfileImageInterface;
use App\Contracts\ProfileUpdateServiceInterface;
use App\Contracts\UserPasswordRepositoryInterface;
use App\Contracts\UserProfileRepositoryInterface;
use App\Proxy\Post\CreatePostProxy;
use App\Repositories\GroupRepository;
use App\Repositories\PostAttachmentRepository;
use App\Repositories\PostRepository;
use App\Repositories\UserPasswordRepository;
use App\Repositories\UserProfileRepository;
use App\Services\Post\PostAttachmentService;
use App\Services\Post\PostService;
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
        $this->app->bind(PostServiceInterface::class, PostService::class);
        $this->app->bind(PostRepositoryInterface::class, PostRepository::class);
        $this->app->bind(GroupRepositoryInterface::class, GroupRepository::class);
        $this->app->bind(CreatePostProxyInterface::class, CreatePostProxy::class);
        $this->app->bind(PostAttachmentServiceInterface::class, PostAttachmentService::class);
        $this->app->bind(PostAttachmentRepositoryInterface::class, PostAttachmentRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
