<?php

namespace App\Http\Controllers;

use App\Services\Post\PostService\PostServiceInterface;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function __construct(
        private readonly PostServiceInterface $postService,
    ) {}

    public function index(Request $request)
    {
        $cursor = $request->query('cursor');
        $user = $request->user();
        $cursor = is_string($cursor) && $cursor !== '' ? $cursor : null;

        $isPartialFeedReload = $request->header('X-Inertia-Partial-Data') === 'feed'
            && $request->header('X-Inertia-Partial-Component') === 'Home';

        $feed = $cursor && ! $isPartialFeedReload
            ? $this->postService->getFeedUntilCursor(userID: $user->id, cursor: $cursor)
            : $this->postService->getFeedPosts(userID: $user->id, cursor: $cursor);

        return Inertia::render('Home', [
            'feed' => $feed,
        ]);
    }
}
