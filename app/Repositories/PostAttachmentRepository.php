<?php

namespace App\Repositories;

use App\Contracts\PostAttachmentRepositoryInterface;
use App\Models\Post;
use App\Models\PostAttachment;

class PostAttachmentRepository implements PostAttachmentRepositoryInterface
{
    public function createForPost(Post $post, array $attributes): PostAttachment
    {
        return $post->attachments()->create($attributes);
    }
}
