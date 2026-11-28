<?php

namespace App\Services\Post\PostService;

use App\Data\PostData;
use App\Models\Post;
use App\Models\User;
use App\Repositories\GroupRepository\GroupRepositoryInterface;
use App\Repositories\PostRepository\PostRepositoryInterface;

class PostService implements PostServiceInterface
{
    public function __construct(
        private readonly PostRepositoryInterface $postRepository,
        private readonly GroupRepositoryInterface $groupRepository,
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

        if (! empty($data['group_id'])) {
            $attributes['group_id'] = $this->groupRepository->findIdByUuid((string) $data['group_id']);
        }

        return $this->postRepository->createForUser($user, $attributes);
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
