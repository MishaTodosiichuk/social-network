<?php

namespace App\Services\Comment\CommentService;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Repositories\CommentRepository\CommentRepositoryInterface;
use App\Traits\EnsuresModelOwner;
use Illuminate\Support\Facades\DB;
use Throwable;

readonly class CommentService implements CommentServiceInterface
{
    use EnsuresModelOwner;

    public function __construct(
        private CommentRepositoryInterface $commentRepository,
    ) {}

    /**
     * @throws Throwable
     */
    public function create(User $user, array $data): Comment
    {
        return DB::transaction(function () use ($user, $data): Comment {
            $post = Post::query()
                ->where('uuid', (string) $data['post_id'])
                ->firstOrFail();

            $parentId = null;

            if (! empty($data['parent_id'])) {
                $parentComment = Comment::query()
                    ->where('uuid', (string) $data['parent_id'])
                    ->where('post_id', $post->id)
                    ->firstOrFail();

                $parentId = $parentComment->id;
            }

            return $this->commentRepository->create($user, [
                'post_id' => $post->id,
                'parent_id' => $parentId,
                'comment' => $data['comment'],
            ]);
        });
    }

    public function update(User $user, Comment $comment, array $data): Comment
    {
        $this->ensureOwner($user, $comment, 'You do not own this comment.');

        return $this->commentRepository->update($comment, [
            'comment' => $data['comment'],
        ]);
    }

    /**
     * @throws Throwable
     */
    public function delete(User $user, Comment $comment): void
    {
        $this->ensureOwner($user, $comment, 'You do not own this comment.');

        $deletedById = $user->getAuthIdentifier();

        DB::transaction(function () use ($comment, $deletedById): void {
            $this->commentRepository->delete(
                $comment,
                $deletedById !== null ? (string) $deletedById : null,
            );
        });
    }
}
