<?php

namespace App\Services\Post\PostService;

use App\Data\PostData;
use App\Models\Post;
use App\Models\User;
use App\Repositories\GroupRepository\GroupRepositoryInterface;
use App\Repositories\PostRepository\PostRepositoryInterface;
use App\Support\RichTextSanitizer;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class PostService implements PostServiceInterface
{
    public function __construct(
        private readonly PostRepositoryInterface $postRepository,
        private readonly GroupRepositoryInterface $groupRepository,
        private readonly RichTextSanitizer $richTextSanitizer,
    ) {}

    public function getFeedPosts(int $perPage = 10, ?string $cursor = null): array
    {
        $paginator = $this->postRepository->getFeedPosts($perPage, $cursor);

        return $this->formatPaginator($paginator);
    }

    public function getFeedUntilCursor(string $cursor, int $perPage = 10): array
    {
        $paginator = $this->postRepository->getFeedPostsUntilCursor($cursor, $perPage);

        return $this->formatPaginator($paginator);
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

    public function delete(User $user, Post $post): void
    {
        $this->ensurePostOwner($user, $post);

        $deletedById = $user->getAuthIdentifier();

        DB::transaction(function () use ($post, $deletedById): void {
            $this->postRepository->delete($post, $deletedById);
        });
    }

    private function ensurePostOwner(User $user, Post $post): void
    {
        if ((int) $post->user_id !== (int) $user->getAuthIdentifier()) {
            throw new AuthorizationException('You do not own this post.');
        }
    }

    private function formatPaginator($paginator): array
    {
        $items = $paginator->getCollection()
            ->map(fn ($post) => PostData::fromModel($post)->toArray())
            ->values()
            ->all();

        return [
            'items' => $items,
            'next_cursor' => $paginator->nextCursor()?->encode(),
            'has_more' => $paginator->hasMorePages(),
        ];
    }
}
