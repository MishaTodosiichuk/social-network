<?php

namespace App\Data;

use App\Models\PostAttachment;
use Illuminate\Support\Facades\Storage;

final readonly class PostAttachmentData
{
    public function __construct(
        public string|int $id,
        public string $name,
        public ?string $url,
        public string $mime,
    ) {}

    public static function fromModel(PostAttachment $attachment): self
    {
        return new self(
            id: $attachment->uuid ?? $attachment->id,
            name: $attachment->name,
            url: $attachment->path ? Storage::disk('public')->url($attachment->path) : null,
            mime: $attachment->mime,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'url' => $this->url,
            'mime' => $this->mime,
        ];
    }
}
