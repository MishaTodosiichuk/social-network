<?php

namespace App\Services\Post\PostAttachmentService;

use App\Models\Post;

interface PostAttachmentServiceInterface
{
    public function storeForPost(Post $post, array $files): void;

    public function deleteAttachmentsByIds(Post $post, array $attachmentIds): void;
}
