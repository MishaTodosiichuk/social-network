<?php

use App\Data\PostData;
use App\Models\Group;
use App\Models\Post;
use App\Models\User;
use App\Proxy\Post\CreatePostProxy\CreatePostProxyInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('координує створення поста та збереження вкладень через CreatePostProxy', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $group = Group::factory()->create();
    $file = UploadedFile::fake()->image('attachment.png');

    /** @var CreatePostProxyInterface $proxy */
    $proxy = app(CreatePostProxyInterface::class);

    $postData = $proxy->handle($user, [
        'body' => 'Пост із вкладенням через проксі',
        'group_id' => $group->uuid,
        'files' => [$file],
    ]);

    expect($postData)->toBeInstanceOf(PostData::class)
        ->and($postData->body)->toBe('Пост із вкладенням через проксі')
        ->and($postData->author)->not->toBeNull()
        ->and($postData->attachments)->toHaveCount(1);

    $post = Post::query()->latest('id')->firstOrFail();
    $attachmentPath = $post->attachments()->firstOrFail()->path;

    expect($post->group_id)->toBe($group->id);
    Storage::disk('public')->assertExists($attachmentPath);
});
