<?php

namespace App\Traits;

trait HasProfileImages
{
    public function getProfileImagePath(string $type): ?string
    {
        return match ($type) {
            'cover' => $this->cover_path ?: null,
            'avatar' => $this->avatar_path ?: null,
            default => null,
        };
    }

    /**
     * @param  array<string, string|null>  $pathsByType
     */
    public function updateProfileImagePaths(array $pathsByType): void
    {
        $updates = [];

        foreach ($pathsByType as $type => $path) {
            match ($type) {
                'cover' => $updates['cover_path'] = $path,
                'avatar' => $updates['avatar_path'] = $path,
                default => null,
            };
        }

        if ($updates !== []) {
            $this->forceFill($updates)->save();
        }
    }
}
