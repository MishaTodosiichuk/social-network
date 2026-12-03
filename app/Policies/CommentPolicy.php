<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use App\Traits\BelongsToUser;

class CommentPolicy
{
    use BelongsToUser;

    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function update(User $user, Comment $comment): bool
    {
        return $this->isAuthor($user, $comment);
    }

    public function delete(User $user, Comment $comment): bool
    {
        return $this->isAuthor($user, $comment);
    }
}
