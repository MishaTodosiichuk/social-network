<?php

use App\Models\Group;
use App\Models\Post;
use App\Models\User;
use App\Services\Post\PostService\PostServiceInterface;
use Illuminate\Auth\Access\AuthorizationException;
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
        ->and($post->uuid)->not->toBeEmpty()
        ->and($post->user_id)->toBe($user->id)
        ->and($post->group_id)->toBe($group->id)
        ->and($post->body)->toBe('Текст нового поста');

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'user_id' => $user->id,
        'group_id' => $group->id,
        'body' => 'Текст нового поста',
    ]);
});

it('створює пост без групи, якщо group_id не передано', function () {
    $user = User::factory()->create();

    /** @var PostServiceInterface $service */
    $service = app(PostServiceInterface::class);

    $post = $service->create($user, [
        'body' => 'Пост без групи',
    ]);

    expect($post->group_id)->toBeNull()
        ->and($post->user_id)->toBe($user->id);
});

it('оновлює текст поста, якщо користувач є автором', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create([
        'user_id' => $user->id,
        'body' => 'Старий текст',
    ]);

    /** @var PostServiceInterface $service */
    $service = app(PostServiceInterface::class);

    $updatedPost = $service->update($user, $post, [
        'body' => 'Оновлений текст',
    ]);

    expect($updatedPost->id)->toBe($post->id)
        ->and($updatedPost->body)->toBe('Оновлений текст');

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'body' => 'Оновлений текст',
    ]);
});

it('кидає AuthorizationException при спробі оновити чужий пост', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $post = Post::factory()->create([
        'user_id' => $owner->id,
        'body' => 'Оригінал',
    ]);

    /** @var PostServiceInterface $service */
    $service = app(PostServiceInterface::class);

    expect(fn () => $service->update($intruder, $post, [
        'body' => 'Спроба змінити',
    ]))->toThrow(AuthorizationException::class);

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'body' => 'Оригінал',
    ]);
});

it('виконує soft delete поста через delete() та заповнює deleted_by', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create([
        'user_id' => $user->id,
    ]);

    /** @var PostServiceInterface $service */
    $service = app(PostServiceInterface::class);

    $service->delete($user, $post);

    $this->assertSoftDeleted('posts', [
        'id' => $post->id,
        'deleted_by' => $user->id,
    ]);

    $deletedPost = Post::withTrashed()->find($post->id);

    expect($deletedPost)->not->toBeNull()
        ->and($deletedPost?->deleted_by)->toBe($user->id);
});

it('кидає AuthorizationException при спробі видалити чужий пост', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $post = Post::factory()->create([
        'user_id' => $owner->id,
    ]);

    /** @var PostServiceInterface $service */
    $service = app(PostServiceInterface::class);

    expect(fn () => $service->delete($intruder, $post))
        ->toThrow(AuthorizationException::class);

    $this->assertNotSoftDeleted('posts', [
        'id' => $post->id,
    ]);
});

it('не повертає soft-deleted пости у вибірці стрічки', function () {
    $user = User::factory()->create();
    $activePost = Post::factory()->create([
        'user_id' => $user->id,
        'body' => 'Активний пост',
    ]);
    $deletedPost = Post::factory()->create([
        'user_id' => $user->id,
        'body' => 'Видалений пост',
    ]);

    /** @var PostServiceInterface $service */
    $service = app(PostServiceInterface::class);
    $service->delete($user, $deletedPost);

    $feed = $service->getFeedPosts(perPage: 10);
    $ids = collect($feed['items'])->pluck('id');

    expect($ids)->toContain($activePost->uuid)
        ->and($ids)->not->toContain($deletedPost->uuid);
});
