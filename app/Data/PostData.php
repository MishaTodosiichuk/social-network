<?php

namespace App\Data;

use App\Enums\ReactionTypeEnum;
use App\Models\Post;
use App\Models\PostAttachment;
use App\Models\PostReaction;

final readonly class PostData
{
    /**
     * @param  list<PostAttachmentData>  $attachments
     * @param  list<PostReactionData>  $reactions
     */
    public function __construct(
        public string $id,
        public ?string $body,
        public string $createdAt,
        public ?AuthorData $author = null,
        public array $attachments = [],
        public array $reactions = [],
    ) {}

    public static function fromModel(Post $post, ?int $currentUserId = null): self
    {
        $attachments = [];

        if ($post->relationLoaded('attachments')) {
            $attachments = $post->attachments
                ->map(static fn (PostAttachment $attachment): PostAttachmentData => PostAttachmentData::fromModel($attachment))
                ->values()
                ->all();
        }

        $reactions = [];

        if ($post->relationLoaded('reactions')) {
            $grouped = $post->reactions->groupBy(
                static function (PostReaction $reaction): string {
                    if ($reaction->type instanceof ReactionTypeEnum) {
                        return $reaction->type->value;
                    }

                    return is_string($reaction->type) ? $reaction->type : '';
                },
            );

            $reactions = collect(ReactionTypeEnum::cases())
                ->map(static function (ReactionTypeEnum $reactionType) use ($grouped, $currentUserId): PostReactionData {
                    $items = $grouped->get($reactionType->value, collect());
                    $hasUserReaction = $currentUserId !== null
                        && $items->contains(
                            static fn (PostReaction $reaction): bool => $reaction->user_id === $currentUserId,
                        );

                    return PostReactionData::fromTypeAndCount(
                        type: $reactionType,
                        count: $items->count(),
                        reactedByCurrentUser: $hasUserReaction,
                    );
                })
                ->values()
                ->all();
        }

        return new self(
            id: (string) ($post->uuid ?? $post->id),
            body: $post->body,
            createdAt: $post->created_at?->toIso8601String() ?? '',
            author: $post->relationLoaded('user') && $post->user
                ? AuthorData::fromModel($post->user)
                : null,
            attachments: $attachments,
            reactions: $reactions,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
            'created_at' => $this->createdAt,
            'author' => $this->author?->toArray(),
            'attachments' => array_map(
                static fn (PostAttachmentData $attachment): array => $attachment->toArray(),
                $this->attachments,
            ),
            'reactions' => array_map(
                static fn (PostReactionData $reaction): array => $reaction->toArray(),
                $this->reactions,
            ),
        ];
    }
}
