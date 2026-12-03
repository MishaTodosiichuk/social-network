<?php

namespace App\Services\Comment\CommentService;

use App\Models\Comment;
use App\Models\User;

interface CommentServiceInterface
{
    public function create(User $user, array $data): Comment;

    public function update(User $user, Comment $comment, array $data): Comment;

    public function delete(User $user, Comment $comment): void;
}
