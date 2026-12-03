<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use App\Traits\BelongsToUser;

class PostPolicy
{
    use BelongsToUser;

    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function update(User $user, Post $post): bool
    {
        return $this->isAuthor($user, $post);
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->isAuthor($user, $post);
    }
}
