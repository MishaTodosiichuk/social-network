<?php

namespace App\Services\Profile\ProfileImageService;

use App\Enums\ImageFoldersEnum;
use App\Models\User;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Throwable;

readonly class ProfileImageService implements ProfileImageServiceInterface
{
    public function __construct(
        private string $diskName = 'public',
    ) {}

    /**
     * @throws Throwable
     */
    public function updateImages(User $user, array $files): void
    {
        $disk = $this->disk();

        $updates = [];
        $storedPaths = [];
        $oldPathsToDelete = [];

        foreach (ImageFoldersEnum::cases() as $imageFolder) {
            $key = $imageFolder->value;
            $file = $files[$key] ?? null;

            if (! $file instanceof UploadedFile) {
                continue;
            }

            $newPath = $file->store($this->directoryFor($user, $imageFolder->value), $this->diskName);

            if ($newPath === false) {
                continue;
            }

            $storedPaths[] = $newPath;

            $oldPath = $user->getProfileImagePath($key);

            if (is_string($oldPath) && $oldPath !== '') {
                $oldPathsToDelete[] = $oldPath;
            }

            $updates[$key] = $newPath;
        }

        if ($updates === []) {
            return;
        }

        try {
            $user->updateProfileImagePaths($updates);
        } catch (Throwable $exception) {
            $this->deletePaths($disk, $storedPaths);

            throw $exception;
        }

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
