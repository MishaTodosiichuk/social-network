<?php

namespace App\Data;

use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Storage;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class UserData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string|Optional $email,
        #[WithCast(DateTimeInterfaceCast::class)]
        public CarbonInterface|string|null|Optional $email_verified_at,
        #[WithCast(DateTimeInterfaceCast::class)]
        public CarbonInterface|string|Optional $created_at,
        #[WithCast(DateTimeInterfaceCast::class)]
        public CarbonInterface|string|Optional $updated_at,
        public string $username,
        public ?string $cover_url,
        public ?string $avatar_url,
    ) {}

    public static function fromModel(User $user): self
    {
        return self::from([
            'id' => $user->uuid,
            'name' => $user->name,
            'email' => $user->email ?? Optional::create(),
            'email_verified_at' => $user->email_verified_at ?? Optional::create(),
            'created_at' => $user->created_at ?? Optional::create(),
            'updated_at' => $user->updated_at ?? Optional::create(),
            'username' => $user->username,
            'cover_url' => $user->cover_path ? Storage::url($user->cover_path) : null,
            'avatar_url' => $user->avatar_path ? Storage::url($user->avatar_path) : null,
        ]);
    }
}
