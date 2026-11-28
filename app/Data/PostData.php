<?php

namespace App\Data;

use App\Models\Post;
use App\Models\PostAttachment;

final readonly class PostData
{
    /**
     * @param  list<PostAttachmentData>  $attachments
     */
    public function __construct(
        public string $id,
        public ?string $body,
        public string $createdAt,
        public ?AuthorData $author = null,
        public array $attachments = [],
    ) {}

    public static function fromModel(Post $post): self
    {
        $attachments = [];

        if ($post->relationLoaded('attachments')) {
            $attachments = $post->attachments
                ->map(static fn (PostAttachment $attachment): PostAttachmentData => PostAttachmentData::fromModel($attachment))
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
        ];
    }
}
