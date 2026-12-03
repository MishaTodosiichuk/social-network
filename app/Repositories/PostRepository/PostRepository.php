<?php

namespace App\Repositories\PostRepository;

use App\Enums\ReactionTypeEnum;
use App\Models\Comment;
use App\Models\Post;
use App\Models\PostReaction;
use App\Models\User;
use App\Support\CommentTreeBuilder;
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
        $paginator = Post::query()
            ->with([
                'user',
                'attachments',
                'reactions',
            ])
            ->latest('id')
            ->cursorPaginate(
                perPage: $perPage,
                cursor: $cursor,
            );

        $posts = $paginator->getCollection();
        $postIds = $posts->pluck('id')->filter()->values();

        if ($postIds->isNotEmpty()) {
            $comments = Comment::query()
                ->whereIn('post_id', $postIds)
                ->with('user')
                ->orderBy('id')
                ->get();

            $treeByPostId = app(CommentTreeBuilder::class)->buildByPostIds($comments);

            $posts->each(static function (Post $post) use ($treeByPostId): void {
                $post->setAttribute('comment_tree', $treeByPostId[$post->id] ?? []);
            });
        } else {
            $posts->each(static function (Post $post): void {
                $post->setAttribute('comment_tree', []);
            });
        }

        return $paginator;
    }
}
