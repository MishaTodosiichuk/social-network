<?php

namespace App\Repositories\CommentRepository;

use App\Models\Comment;
use App\Models\User;

class CommentRepository implements CommentRepositoryInterface
{
    public function create(User $user, array $attributes): Comment
    {
        $comment = Comment::query()->create([
            'post_id' => $attributes['post_id'],
            'user_id' => (int) $user->getAuthIdentifier(),
            'parent_id' => $attributes['parent_id'] ?? null,
            'comment' => $attributes['comment'],
        ]);

        return $comment->load('user', 'parent', 'replies.user', 'replies.parent');
    }

    public function update(Comment $comment, array $attributes): Comment
    {
        $comment->update([
            'comment' => $attributes['comment'],
        ]);

        return ($comment->fresh() ?? $comment)->load('user', 'parent', 'replies.user', 'replies.parent');
    }

    public function delete(Comment $comment, ?string $deletedById = null): void
    {
        if ($deletedById !== null) {
            $comment->forceFill(['deleted_by' => (int) $deletedById])->save();
        }

        $comment->delete();
    }
}
