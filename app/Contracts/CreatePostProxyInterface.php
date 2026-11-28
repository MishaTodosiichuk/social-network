<?php

namespace App\Contracts;

use App\Data\PostData;
use App\Models\User;

interface CreatePostProxyInterface
{
    public function handle(User $user, array $data): PostData;
}
