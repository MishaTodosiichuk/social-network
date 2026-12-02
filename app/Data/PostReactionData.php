<?php

namespace App\Data;

use App\Enums\ReactionTypeEnum;

final readonly class PostReactionData
{
    public function __construct(
        public string $type,
        public int $count,
        public bool $reactedByCurrentUser = false,
    ) {}

    public static function fromTypeAndCount(
        string|ReactionTypeEnum $type,
        int $count,
        bool $reactedByCurrentUser = false,
    ): self {
        $resolvedType = $type instanceof ReactionTypeEnum
            ? $type->value
            : $type;

        return new self(
            type: $resolvedType,
            count: $count,
            reactedByCurrentUser: $reactedByCurrentUser,
        );
    }

    /**
     * @return array{type: string, count: int, reacted_by_current_user: bool}
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'count' => $this->count,
            'reacted_by_current_user' => $this->reactedByCurrentUser,
        ];
    }
}
