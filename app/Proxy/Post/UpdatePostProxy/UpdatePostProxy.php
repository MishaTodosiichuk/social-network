<?php

namespace App\Proxy\Post\UpdatePostProxy;

use App\Data\PostData;
use App\Models\Post;
use App\Models\User;
use App\Services\Post\PostAttachmentService\PostAttachmentServiceInterface;
use App\Services\Post\PostService\PostServiceInterface;
use Illuminate\Support\Facades\DB;
use Throwable;

final readonly class UpdatePostProxy implements UpdatePostProxyInterface
{
    public function __construct(
        private PostServiceInterface $postService,
        private PostAttachmentServiceInterface $postAttachmentService,
    ) {}

    /**
     * @throws Throwable
     */
    public function handle(User $user, Post $post, array $data): PostData
    {
        $post = DB::transaction(function () use ($user, $post, $data): Post {
            $post = $this->postService->update($user, $post, $data);

            if (! empty($data['deleted_attachments']) && is_array($data['deleted_attachments'])) {
                $this->postAttachmentService->deleteAttachmentsByIds($post, $data['deleted_attachments']);
            }

            if (! empty($data['files']) && is_array($data['files'])) {
                $this->postAttachmentService->storeForPost($post, $data['files']);
            }

            $post->unsetRelation('attachments');

            return $post->load(['user', 'attachments']);
        });

        return PostData::fromModel($post);
    }
}
