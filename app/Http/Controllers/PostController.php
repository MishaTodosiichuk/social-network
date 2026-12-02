<?php

namespace App\Http\Controllers;

use App\Http\Requests\Post\PostReactionRequest;
use App\Http\Requests\Post\StoreRequest;
use App\Http\Requests\Post\UpdateRequest;
use App\Models\Post;
use App\Proxy\Post\CreatePostProxy\CreatePostProxyInterface;
use App\Proxy\Post\UpdatePostProxy\UpdatePostProxyInterface;
use App\Services\Post\PostService\PostServiceInterface;
use App\Support\BannerPayload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(
        private readonly CreatePostProxyInterface $createPostProxy,
        private readonly UpdatePostProxyInterface $updatePostProxy,
        private readonly PostServiceInterface $postService,
    ) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): RedirectResponse
    {
        $this->createPostProxy->handle(
            user: $request->user(),
            data: $request->validated(),
        );

        return redirect()
            ->route('home')
            ->with(
                'banner',
                BannerPayload::success(
                    title: 'Post created',
                    message: 'Post created successfully.',
                )->toArray(),
            );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);

        $this->updatePostProxy->handle(
            user: $request->user(),
            post: $post,
            data: $request->validated(),
        );

        return redirect()
            ->route('home')
            ->with(
                'banner',
                BannerPayload::success(
                    title: 'Post updated',
                    message: 'Post updated successfully.',
                )->toArray(),
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $this->postService->delete(
            user: $request->user(),
            post: $post,
        );

        return redirect()
            ->route('home')
            ->with(
                'banner',
                BannerPayload::success(
                    title: 'Post deleted',
                    message: 'Post deleted successfully.',
                )->toArray(),
            );
    }

    public function reaction(PostReactionRequest $request, Post $post): JsonResponse
    {
        $reactions = $this->postService->toggleReaction(
            $request->user(),
            $post,
            (string) $request->validated('type'),
        );

        return response()->json([
            'reactions' => $reactions,
        ]);
    }
}
