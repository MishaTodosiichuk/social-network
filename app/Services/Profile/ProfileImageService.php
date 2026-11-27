<?php

namespace App\Services\Profile;

use App\Contracts\ProfileImageInterface;
use App\Models\User;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProfileImageService implements ProfileImageInterface
{
    private const IMAGE_FOLDERS = [
        'cover' => 'covers',
        'avatar' => 'avatars',
    ];

    public function __construct(
        private readonly string $diskName = 'public',
    ) {}

    public function updateImages(User $user, array $files): void
    {
        $disk = $this->disk();

        $updates = [];
        $oldPathsToDelete = [];

        foreach (self::IMAGE_FOLDERS as $type => $folder) {
            $file = $files[$type] ?? null;

            if (! $file instanceof UploadedFile) {
                continue;
            }

            $newPath = $file->store($this->directoryFor($user, $folder), $this->diskName);

            if ($newPath === false) {
                continue;
            }

            $oldPath = $user->getProfileImagePath($type);

            if ($oldPath !== null) {
                $oldPathsToDelete[] = $oldPath;
            }

            $updates[$type] = $newPath;
        }

        if ($updates === []) {
            return;
        }

        $user->updateProfileImagePaths($updates);
        $this->deletePaths($disk, $oldPathsToDelete);
    }

    private function directoryFor(User $user, string $folder): string
    {
        return "profiles/{$user->uuid}/{$folder}";
    }

    /**
     * @param  list<string>  $paths
     */
    private function deletePaths(Filesystem $disk, array $paths): void
    {
        foreach ($paths as $path) {
            $disk->delete($path);
        }
    }

    private function disk(): Filesystem
    {
        return Storage::disk($this->diskName);
    }
}
