<?php

namespace App\Support;

use App\Data\CommentData;
use App\Models\Comment;
use Illuminate\Support\Collection;

class CommentTreeBuilder
{
    /**
     * @param  Collection<int, Comment>  $comments
     * @return array<int, list<CommentData>>
     */
    public function buildByPostIds(Collection $comments): array
    {
        if ($comments->isEmpty()) {
            return [];
        }

        $childrenByParentId = $comments
            ->filter(static fn (Comment $comment): bool => $comment->parent_id !== null)
            ->groupBy('parent_id');

        $rootsByPostId = $comments
            ->filter(static fn (Comment $comment): bool => $comment->parent_id === null)
            ->groupBy('post_id');

        $result = [];

        foreach ($rootsByPostId as $postId => $rootComments) {
            $result[(int) $postId] = $rootComments
                ->map(fn (Comment $comment): CommentData => $this->mapNode($comment, $childrenByParentId, null))
                ->values()
                ->all();
        }

        return $result;
    }

    /**
     * @param  Collection<int|string, Collection<int, Comment>>  $childrenByParentId
     */
    private function mapNode(
        Comment $comment,
        Collection $childrenByParentId,
        ?string $parentUuid,
    ): CommentData {
        /** @var Collection<int, Comment> $rawChildren */
        $rawChildren = $childrenByParentId->get($comment->id, collect());

        $replies = $rawChildren
            ->map(fn (Comment $child): CommentData => $this->mapNode($child, $childrenByParentId, $comment->uuid))
            ->values()
            ->all();

        $commentData = CommentData::fromModel($comment, $parentUuid);

        return new CommentData(
            id: $commentData->id,
            comment: $commentData->comment,
            createdAt: $commentData->createdAt,
            updatedAt: $commentData->updatedAt,
            parentId: $commentData->parentId,
            author: $commentData->author,
            replies: $replies,
        );
    }
}
