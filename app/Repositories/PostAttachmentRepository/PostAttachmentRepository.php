<?php

namespace App\Repositories\PostAttachmentRepository;

use App\Models\Post;
use App\Models\PostAttachment;

class PostAttachmentRepository implements PostAttachmentRepositoryInterface
{
    public function createForPost(Post $post, array $attributes): PostAttachment
    {
        return $post->attachments()->create($attributes);
    }
}
