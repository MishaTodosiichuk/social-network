<?php

namespace App\Proxy\Post\UpdatePostProxy;

use App\Data\PostData;
use App\Models\Post;
use App\Models\User;

interface UpdatePostProxyInterface
{
    public function handle(User $user, Post $post, array $data): PostData;
}
