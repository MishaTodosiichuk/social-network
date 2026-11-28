<?php

namespace App\Repositories;

use App\Contracts\PostRepositoryInterface;
use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Pagination\Cursor;

class PostRepository implements PostRepositoryInterface
{
    public function getFeedPosts(int $perPage = 10, ?string $cursor = null): CursorPaginator
    {
        return $this->paginateFeed($perPage, $cursor);
    }

    public function getFeedPostsUntilCursor(string $cursor, int $perPage = 10): CursorPaginator
    {
        $decodedCursor = Cursor::fromEncoded($cursor);

        if (! $decodedCursor) {
            return $this->getFeedPosts($perPage, null);
        }

        $cursorId = $decodedCursor->parameter('id');

        if (! is_numeric($cursorId)) {
            return $this->getFeedPosts($perPage, null);
        }

        $countBeforeCursor = Post::query()
            ->where('id', '>=', (int) $cursorId)
            ->count();

        $limit = max($perPage, $countBeforeCursor);

        return $this->paginateFeed($limit, null);
    }

    public function createForUser(User $user, array $attributes): Post
    {
        $post = Post::query()->create([
            'body' => $attributes['body'] ?? null,
            'user_id' => $user->id,
            'group_id' => $attributes['group_id'] ?? null,
        ]);

        return $post->load('user');
    }

    private function paginateFeed(int $perPage, ?string $cursor): CursorPaginator
    {
        return Post::query()
            ->with('user', 'attachments')
            ->latest('id')
            ->cursorPaginate(
                perPage: $perPage,
                cursorName: 'cursor',
                cursor: $cursor,
            );
    }
}
