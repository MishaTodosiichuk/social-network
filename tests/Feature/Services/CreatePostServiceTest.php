<?php

use App\Models\Group;
use App\Models\Post;
use App\Models\User;
use App\Services\Post\PostService\PostServiceInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('створює пост через PostService і підставляє id групи за uuid', function () {
    $user = User::factory()->create();
    $group = Group::factory()->create();

    /** @var PostServiceInterface $service */
    $service = app(PostServiceInterface::class);

    $post = $service->create($user, [
        'body' => 'Текст нового поста',
        'group_id' => $group->uuid,
    ]);

    expect($post)->toBeInstanceOf(Post::class)
        ->and($post->user_id)->toBe($user->id)
        ->and($post->group_id)->toBe($group->id)
        ->and($post->body)->toBe('Текст нового поста');
});
