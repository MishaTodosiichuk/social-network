<?php

namespace App\Services\Post\PostService;

use App\Models\Post;
use App\Models\User;

interface PostServiceInterface
{
    public function getFeedPosts(int $userID, ?string $cursor = null, int $perPage = 10): array;

    public function getFeedUntilCursor(int $userID, string $cursor, int $perPage = 10): array;

    public function create(User $user, array $data): Post;

    public function update(User $user, Post $post, array $data): Post;

    public function delete(User $user, Post $post): void;

    public function toggleReaction(User $user, Post $post, string $type);
}
