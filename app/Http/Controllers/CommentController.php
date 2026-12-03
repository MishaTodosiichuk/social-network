<?php

namespace App\Http\Controllers;

use App\Http\Requests\Comment\StoreRequest;
use App\Http\Requests\Comment\UpdateRequest;
use App\Models\Comment;
use App\Services\Comment\CommentService\CommentServiceInterface;
use App\Support\BannerPayload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(
        private readonly CommentServiceInterface $commentService,
    ) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): RedirectResponse
    {
        $this->commentService->create(
            user: $request->user(),
            data: $request->validated()
        );

        return redirect()
            ->route('home')
            ->with(
                'banner',
                BannerPayload::success(
                    title: 'Comment created',
                    message: 'Comment created successfully.',
                )->toArray(),
            );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Comment $comment)
    {
        $this->authorize('update', $comment);

        $this->commentService->update(
            user: $request->user(),
            comment: $comment,
            data: $request->validated()
        );

        return redirect()
            ->route('home')
            ->with(
                'banner',
                BannerPayload::success(
                    title: 'Comment updated',
                    message: 'Comment updated successfully.',
                )->toArray(),
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Comment $comment)
    {
        $this->commentService->delete(
            user: $request->user(),
            comment: $comment
        );

        return redirect()
            ->route('home')
            ->with(
                'banner',
                BannerPayload::success(
                    title: 'Comment deleted',
                    message: 'Comment deleted successfully.',
                )->toArray(),
            );
    }
}
