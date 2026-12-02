<?php

namespace App\Services\Post\PostService;

use App\Data\PostData;
use App\Data\PostReactionData;
use App\Enums\ReactionTypeEnum;
use App\Models\Post;
use App\Models\PostReaction;
use App\Models\User;
use App\Repositories\GroupRepository\GroupRepositoryInterface;
use App\Repositories\PostRepository\PostRepositoryInterface;
use App\Support\RichTextSanitizer;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

readonly class PostService implements PostServiceInterface
{
    public function __construct(
        private PostRepositoryInterface $postRepository,
        private GroupRepositoryInterface $groupRepository,
        private RichTextSanitizer $richTextSanitizer,
    ) {}

    public function getFeedPosts(int $userID, ?string $cursor = null, int $perPage = 10): array
    {
        $paginator = $this->postRepository->getFeedPosts($perPage, $cursor);

        return $this->formatPaginator($paginator, $userID);
    }

    public function getFeedUntilCursor(int $userID, string $cursor, int $perPage = 10): array
    {
        $paginator = $this->postRepository->getFeedPostsUntilCursor($cursor, $perPage);

        return $this->formatPaginator($paginator, $userID);
    }

    public function create(User $user, array $data): Post
    {
        $attributes = $data;

        $attributes['body'] = $this->richTextSanitizer->sanitize($data['body']);

        if (! empty($data['group_id'])) {
            $attributes['group_id'] = $this->groupRepository->findIdByUuid((string) $data['group_id']);
        }

        return $this->postRepository->createForUser($user, $attributes);
    }

    public function update(User $user, Post $post, array $data): Post
    {
        $this->ensurePostOwner($user, $post);

        $attributes = [];

        if (array_key_exists('body', $data) && $data['body'] !== null) {
            $attributes['body'] = $this->richTextSanitizer->sanitize($data['body']);
        }

        return $this->postRepository->update($post, $attributes);
    }

    /**
     * @throws Throwable
     */
    public function delete(User $user, Post $post): void
    {
        $this->ensurePostOwner($user, $post);

        $deletedById = $user->getAuthIdentifier();

        DB::transaction(function () use ($post, $deletedById): void {
            $this->postRepository->delete($post, $deletedById);
        });
    }

    /**
     * @throws Throwable
     */
    public function toggleReaction(User $user, Post $post, ReactionTypeEnum|string $type): array
    {
        $reactionType = $type instanceof ReactionTypeEnum
            ? $type
            : ReactionTypeEnum::from($type);

        $userId = (int) $user->getAuthIdentifier();

        $groupedReactions = DB::transaction(function () use ($userId, $post, $reactionType): Collection {
            $existing = $this->postRepository->findUserReactionOfType($post, $userId, $reactionType);

            if ($existing !== null) {
                $this->postRepository->deleteReaction($existing);
            } else {
                $this->postRepository->createReaction($post, $userId, $reactionType);
            }

            return $this->postRepository->getGroupedReactions($post);
        });

        return collect(ReactionTypeEnum::cases())
            ->map(static function (ReactionTypeEnum $enumCase) use ($groupedReactions, $userId): array {
                $items = $groupedReactions->get($enumCase->value, collect());
                $hasUserReaction = $items->contains(
                    static fn (PostReaction $reaction): bool => (int) $reaction->user_id === $userId,
                );

                return PostReactionData::fromTypeAndCount(
                    type: $enumCase,
                    count: $items->count(),
                    reactedByCurrentUser: $hasUserReaction,
                )->toArray();
            })
            ->values()
            ->all();
    }

    private function ensurePostOwner(User $user, Post $post): void
    {
        if ((int) $post->user_id !== (int) $user->getAuthIdentifier()) {
            throw new AuthorizationException('You do not own this post.');
        }
    }

    private function formatPaginator(Paginator|CursorPaginator $paginator, ?int $currentUserId = null): array
    {
        $items = $paginator->getCollection()
            ->map(static fn (Post $post): array => PostData::fromModel($post, $currentUserId)->toArray())
            ->values()
            ->all();

        return [
            'items' => $items,
            'next_cursor' => method_exists($paginator, 'nextCursor')
                ? $paginator->nextCursor()?->encode()
                : null,
            'has_more' => $paginator->hasMorePages(),
        ];
    }
}
