<?php

namespace App\Services\Post\PostAttachmentService;

use App\Models\Post;
use App\Repositories\PostAttachmentRepository\PostAttachmentRepositoryInterface;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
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
            foreach ($uploadedFiles as $file) {
                $path = $file->store($directory, $this->diskName);

                if ($path === false) {
                    continue;
                }

                $storedPaths[] = $path;

                $this->attachmentRepository->createForPost($post, [
                    'path' => $path,
                    'name' => $file->getClientOriginalName(),
                    'mime' => $file->getClientMimeType() ?? $file->getMimeType() ?? 'application/octet-stream',
                    'size' => $file->getSize(),
                ]);
            }
        } catch (\Throwable $e) {
            $this->deletePaths($disk, $storedPaths);

            throw $e;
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
