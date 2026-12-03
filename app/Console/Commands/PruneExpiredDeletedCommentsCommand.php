<?php

namespace App\Console\Commands;

use App\Models\Comment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class PruneExpiredDeletedCommentsCommand extends Command
{
    protected $signature = 'comments:prune-expired {--days=30}';

    protected $description = 'Permanently delete soft-deleted comments and their nested replies older than N days';

    /**
     * @throws Throwable
     */
    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $cutoff = now()->subDays($days);

        $deletedCount = 0;

        Comment::onlyTrashed()
            ->where('deleted_at', '<=', $cutoff)
            ->orderBy('id')
            ->chunkById(100, function ($comments) use (&$deletedCount): void {
                foreach ($comments as $comment) {
                    // Якщо коментар уже був видалений як нащадок іншого простроченого коментаря в цьому ж запуску — пропускаємо
                    if (! Comment::withTrashed()->whereKey($comment->getKey())->exists()) {
                        continue;
                    }

                    $deletedCount += $this->purgeComment($comment);
                }
            });

        $this->info("Pruned {$deletedCount} expired deleted comments.");

        return self::SUCCESS;
    }

    /**
     * @throws Throwable
     */
    private function purgeComment(Comment $comment): int
    {
        return DB::transaction(function () use ($comment): int {
            $purged = 0;

            Comment::withTrashed()
                ->where('parent_id', $comment->id)
                ->orderBy('id')
                ->get()
                ->each(function (Comment $reply) use (&$purged): void {
                    $purged += $this->purgeComment($reply);
                });

            $comment->forceDelete();

            return $purged + 1;
        });
    }
}
