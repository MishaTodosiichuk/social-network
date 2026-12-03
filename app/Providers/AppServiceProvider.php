<?php

namespace App\Providers;

use App\Proxy\Post\CreatePostProxy\CreatePostProxy;
use App\Proxy\Post\CreatePostProxy\CreatePostProxyInterface;
use App\Proxy\Post\UpdatePostProxy\UpdatePostProxy;
use App\Proxy\Post\UpdatePostProxy\UpdatePostProxyInterface;
use App\Repositories\CommentRepository\CommentRepository;
use App\Repositories\CommentRepository\CommentRepositoryInterface;
use App\Repositories\GroupRepository\GroupRepository;
use App\Repositories\GroupRepository\GroupRepositoryInterface;
use App\Repositories\PostAttachmentRepository\PostAttachmentRepository;
use App\Repositories\PostAttachmentRepository\PostAttachmentRepositoryInterface;
use App\Repositories\PostRepository\PostRepository;
use App\Repositories\PostRepository\PostRepositoryInterface;
use App\Repositories\UserPasswordRepository\UserPasswordRepository;
use App\Repositories\UserPasswordRepository\UserPasswordRepositoryInterface;
use App\Repositories\UserProfileRepository\UserProfileRepository;
use App\Repositories\UserProfileRepository\UserProfileRepositoryInterface;
use App\Services\Comment\CommentService\CommentService;
use App\Services\Comment\CommentService\CommentServiceInterface;
use App\Services\Post\PostAttachmentService\PostAttachmentService;
use App\Services\Post\PostAttachmentService\PostAttachmentServiceInterface;
use App\Services\Post\PostService\PostService;
use App\Services\Post\PostService\PostServiceInterface;
use App\Services\Profile\PasswordUpdateService\PasswordUpdateService;
use App\Services\Profile\PasswordUpdateService\PasswordUpdateServiceInterface;
use App\Services\Profile\ProfileImageService\ProfileImageService;
use App\Services\Profile\ProfileImageService\ProfileImageServiceInterface;
use App\Services\Profile\ProfileUpdateService\ProfileUpdateService;
use App\Services\Profile\ProfileUpdateService\ProfileUpdateServiceInterface;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ProfileImageServiceInterface::class, ProfileImageService::class);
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
        $this->app->bind(UpdatePostProxyInterface::class, UpdatePostProxy::class);
        $this->app->bind(CommentServiceInterface::class, CommentService::class);
        $this->app->bind(CommentRepositoryInterface::class, CommentRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
