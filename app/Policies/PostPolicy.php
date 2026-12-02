<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function update(User $user, Post $post): bool
    {
        return $post->user_id !== null && (int) $post->user_id === (int) $user->getAuthIdentifier();
    }

    public function delete(User $user, Post $post): bool
    {
        return $post->user_id !== null && (int) $post->user_id === (int) $user->getAuthIdentifier();
    }
}
