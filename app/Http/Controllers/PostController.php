<?php

namespace App\Http\Controllers;

use App\Http\Requests\Post\StoreRequest;
use App\Http\Requests\Post\UpdateRequest;
use App\Models\Post;
use App\Proxy\Post\CreatePostProxy\CreatePostProxyInterface;
use App\Support\BannerPayload;
use Illuminate\Http\RedirectResponse;

class PostController extends Controller
{
    public function __construct(
        private readonly CreatePostProxyInterface $postProxy,
    ) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): RedirectResponse
    {
        $this->postProxy->handle(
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
    public function update(UpdateRequest $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }
}
