<?php

namespace App\Proxy\Post\CreatePostProxy;

use App\Data\PostData;
use App\Models\User;

interface CreatePostProxyInterface
{
    public function handle(User $user, array $data): PostData;
}
