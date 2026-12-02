<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PruneExpiredDeletedPostsCommand extends Command
{
    protected $signature = 'posts:prune-expired {--days=30}';

    protected $description = 'Permanently delete soft-deleted posts and their files older than N days';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $cutoff = now()->subDays($days);

        $deletedCount = 0;

        Post::onlyTrashed()
            ->where('deleted_at', '<=', $cutoff)
            ->with('attachments')
            ->chunkById(100, function ($posts) use (&$deletedCount): void {
                foreach ($posts as $post) {
                    $this->purgePost($post);
                    $deletedCount++;
                }
            });

        $this->info("Pruned {$deletedCount} expired deleted posts.");

        return self::SUCCESS;
    }

    /**
     * @throws Throwable
     */
    private function purgePost(Post $post): void
    {
        DB::transaction(function () use ($post): void {
            foreach ($post->attachments as $attachment) {
                $diskName = is_string($attachment->disk ?? null) && $attachment->disk !== ''
                    ? $attachment->disk
                    : 'public';

                if (is_string($attachment->path) && $attachment->path !== '') {
                    Storage::disk($diskName)->delete($attachment->path);
                }

                $attachment->forceDelete();
            }

            if (is_string($post->uuid) && $post->uuid !== '') {
                Storage::disk('public')->deleteDirectory("posts/{$post->uuid}");
            }

            $post->forceDelete();
        });
    }
}
