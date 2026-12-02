<?php

namespace App\Repositories\PostRepository;

use App\Models\Post;
use App\Models\PostReaction;
use App\Models\User;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Support\Collection;

interface PostRepositoryInterface
{
    public function getFeedPosts(int $perPage = 10, ?string $cursor = null): CursorPaginator;

    public function getFeedPostsUntilCursor(string $cursor, int $perPage = 10): CursorPaginator;

    public function createForUser(User $user, array $attributes): Post;

    public function update(Post $post, array $attributes): Post;

    public function delete(Post $post, ?string $deletedById = null): void;

    public function deleteReaction(PostReaction $reaction): void;

    public function getGroupedReactions(Post $post): Collection;
}
