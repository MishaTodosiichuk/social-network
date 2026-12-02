<?php

namespace App\Services\Post\PostAttachmentService;

use App\Models\Post;
use App\Repositories\PostAttachmentRepository\PostAttachmentRepositoryInterface;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PostAttachmentService implements PostAttachmentServiceInterface
{
    public function __construct(
        private readonly PostAttachmentRepositoryInterface $attachmentRepository,
        private readonly string $diskName = 'public',
    ) {}

    public function storeForPost(Post $post, array $files): void
    {
        $uploadedFiles = array_values(array_filter(
            $files,
            static fn (mixed $file): bool => $file instanceof UploadedFile,
        ));

        if ($uploadedFiles === []) {
            return;
        }

        $disk = $this->disk();
        $directory = $this->directoryFor($post);
        $storedPaths = [];

        try {
            DB::transaction(function () use ($post, $uploadedFiles, $directory, $disk, &$storedPaths): void {
                foreach ($uploadedFiles as $file) {
                    $path = $file->store($directory, $this->diskName);

                    if ($path === false) {
                        continue;
                    }

                    $storedPaths[] = $path;

                    $size = $file->getSize();
                    if ($size === null) {
                        $size = $disk->exists($path) ? $disk->size($path) : 0;
                    }

                    $this->attachmentRepository->createForPost($post, [
                        'path' => $path,
                        'name' => $file->getClientOriginalName(),
                        'mime' => $file->getClientMimeType() ?? $file->getMimeType() ?? 'application/octet-stream',
                        'size' => $size,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            $this->deletePaths($disk, $storedPaths);

            throw $e;
        }
    }

    public function deleteAttachmentsByIds(Post $post, array $attachmentIds): void
    {
        if ($attachmentIds === []) {
            return;
        }

        $post->loadMissing('attachments');

        $targets = $post->attachments->whereIn('id', $attachmentIds);

        foreach ($targets as $attachment) {
            $diskName = is_string($attachment->disk ?? null) && $attachment->disk !== ''
                ? $attachment->disk
                : $this->diskName;

            $path = $attachment->path;

            if (is_string($path) && $path !== '') {
                Storage::disk($diskName)->delete($path);
            }

            $attachment->delete();
        }
    }

    private function directoryFor(Post $post): string
    {
        return "posts/{$post->uuid}/attachments";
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
