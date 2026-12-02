<?php

namespace App\Repositories\PostRepository;

use App\Enums\ReactionTypeEnum;
use App\Models\Post;
use App\Models\PostReaction;
use App\Models\User;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Pagination\Cursor;
use Illuminate\Support\Collection;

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
            return $this->getFeedPosts($perPage);
        }

        $cursorId = $decodedCursor->parameter('id');

        if (! is_numeric($cursorId)) {
            return $this->getFeedPosts($perPage);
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

    public function update(Post $post, array $attributes): Post
    {
        $post->update($attributes);

        return $post->fresh() ?? $post;
    }

    public function delete(Post $post, ?string $deletedById = null): void
    {
        if ($deletedById !== null) {
            $post->forceFill(['deleted_by' => $deletedById])->save();
        }

        $post->delete();
    }

    public function findUserReactionOfType(Post $post, int $userId, ReactionTypeEnum|string $type): ?PostReaction
    {
        $typeValue = $type instanceof ReactionTypeEnum ? $type->value : $type;

        return PostReaction::query()
            ->where('user_id', $userId)
            ->where('post_id', $post->id)
            ->where('type', $typeValue)
            ->first();
    }

    public function createReaction(Post $post, int $userId, ReactionTypeEnum|string $type): PostReaction
    {
        $typeValue = $type instanceof ReactionTypeEnum ? $type->value : $type;

        return PostReaction::query()->create([
            'post_id' => $post->id,
            'user_id' => $userId,
            'type' => $typeValue,
        ]);
    }

    public function deleteReaction(PostReaction $reaction): void
    {
        $reaction->delete();
    }

    /**
     * @return Collection<string, Collection<int, PostReaction>>
     */
    public function getGroupedReactions(Post $post): Collection
    {
        return PostReaction::query()
            ->where('post_id', $post->id)
            ->get()
            ->groupBy(static function (PostReaction $reaction): string {
                if ($reaction->type instanceof ReactionTypeEnum) {
                    return $reaction->type->value;
                }

                return is_string($reaction->type) ? $reaction->type : '';
            });
    }

    private function paginateFeed(int $perPage, ?string $cursor): CursorPaginator
    {
        return Post::query()
            ->with('user', 'attachments', 'reactions')
            ->latest('id')
            ->cursorPaginate(
                perPage: $perPage,
                cursor: $cursor,
            );
    }
}
