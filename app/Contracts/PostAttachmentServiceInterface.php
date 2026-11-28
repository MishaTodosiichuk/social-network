<?php

namespace App\Contracts;

use App\Models\Post;

interface PostAttachmentServiceInterface
{
    public function storeForPost(Post $post, array $files): void;
}
