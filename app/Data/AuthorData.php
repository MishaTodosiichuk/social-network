<?php

namespace App\Data;

use App\Models\User;
use Illuminate\Support\Facades\Storage;

final readonly class AuthorData
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $username = null,
        public ?string $avatar_url = null,
    ) {}

    public static function fromModel(User $user): self
    {
        return new self(
            id: (string) ($user->uuid ?? $user->id),
            name: $user->name,
            username: $user->username ?? null,
            avatar_url: $user->avatar_path ? Storage::disk('public')->url($user->avatar_path) : null,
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
            'username' => $this->username,
            'avatar_url' => $this->avatar_url,
        ];
    }
}
