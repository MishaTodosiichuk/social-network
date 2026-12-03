<?php

namespace App\Proxy\Post\CreatePostProxy;

use App\Data\PostData;
use App\Models\User;
use App\Services\Post\PostAttachmentService\PostAttachmentServiceInterface;
use App\Services\Post\PostService\PostServiceInterface;
use Illuminate\Support\Facades\DB;
use Throwable;

final readonly class CreatePostProxy implements CreatePostProxyInterface
{
    public function __construct(
        private PostServiceInterface $postService,
        private PostAttachmentServiceInterface $postAttachmentService,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws Throwable
     */
    public function handle(User $user, array $data): PostData
    {
        $post = DB::transaction(function () use ($user, $data) {
            $post = $this->postService->create($user, $data);

            if (! empty($data['files']) && is_array($data['files'])) {
                $this->postAttachmentService->storeForPost($post, $data['files']);
            }

            return $post->load(['user', 'attachments']);
        });

        return PostData::fromModel($post);
    }
}
