<?php

namespace App\Data;

use App\Models\Comment;

final readonly class CommentData
{
    /**
     * @param  list<CommentData>  $replies
     */
    public function __construct(
        public string $id,
        public string $comment,
        public string $createdAt,
        public string $updatedAt = '',
        public ?string $parentId = null,
        public ?AuthorData $author = null,
        public array $replies = [],
    ) {}

    public static function fromModel(Comment $comment, ?string $parentUuid = null): self
    {
        $replies = [];

        if ($comment->relationLoaded('replies')) {
            $replies = $comment->replies
                ->map(static fn (Comment $reply): self => self::fromModel($reply, $comment->uuid))
                ->values()
                ->all();
        }

        $resolvedParentId = $parentUuid
            ?? ($comment->relationLoaded('parent') ? $comment->parent?->uuid : null);

        $createdAt = $comment->created_at?->toIso8601String() ?? '';
        $updatedAt = $comment->updated_at?->toIso8601String() ?? $createdAt;

        return new self(
            id: $comment->uuid,
            comment: $comment->comment,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            parentId: $resolvedParentId,
            author: $comment->relationLoaded('user') && $comment->user
                ? AuthorData::fromModel($comment->user)
                : null,
            replies: $replies,
        );
    }

    public function isEdited(): bool
    {
        if ($this->createdAt === '' || $this->updatedAt === '') {
            return false;
        }

        return strtotime($this->updatedAt) > strtotime($this->createdAt);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'comment' => $this->comment,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'is_edited' => $this->isEdited(),
            'parent_id' => $this->parentId,
            'author' => $this->author?->toArray(),
            'replies' => array_map(
                static fn (self $reply): array => $reply->toArray(),
                $this->replies,
            ),
        ];
    }
}
