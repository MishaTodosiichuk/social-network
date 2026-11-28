<?php

namespace App\Services\Post\PostAttachmentService;

use App\Models\Post;

interface PostAttachmentServiceInterface
{
    public function storeForPost(Post $post, array $files): void;
}
