<?php

namespace App\Services\Post\PostService;

use App\Models\Post;
use App\Models\User;

interface PostServiceInterface
{
    public function getFeedPosts(int $perPage = 10, ?string $cursor = null): array;

    public function getFeedUntilCursor(string $cursor, int $perPage = 10): array;

    public function create(User $user, array $data): Post;

    public function update(User $user, Post $post, array $data): Post;

    public function delete(User $user, Post $post): void;
}
