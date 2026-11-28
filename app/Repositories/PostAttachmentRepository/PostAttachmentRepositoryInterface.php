<?php

namespace App\Repositories\PostAttachmentRepository;

use App\Models\Post;
use App\Models\PostAttachment;

interface PostAttachmentRepositoryInterface
{
    public function createForPost(Post $post, array $attributes): PostAttachment;
}
