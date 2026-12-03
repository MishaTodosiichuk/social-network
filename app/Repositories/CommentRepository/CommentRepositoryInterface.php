<?php

namespace App\Repositories\CommentRepository;

use App\Models\Comment;
use App\Models\User;

interface CommentRepositoryInterface
{
    public function create(User $user, array $attributes): Comment;

    public function update(Comment $comment, array $attributes): Comment;

    public function delete(Comment $comment, ?string $deletedById = null): void;
}
