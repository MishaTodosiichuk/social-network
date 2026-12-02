<?php

use App\Data\PostData;
use App\Models\Post;
use App\Models\User;
use App\Proxy\Post\UpdatePostProxy\UpdatePostProxy;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('оновлює вміст поста, видаляє вибрані вкладення та зберігає нові файли', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create([
        'body' => '<p>Old body</p>',
    ]);

    $existingFile = UploadedFile::fake()->create('old.pdf', 100, 'application/pdf');
    $existingPath = $existingFile->store("posts/{$post->uuid}/attachments", 'public');

    $existingAttachment = $post->attachments()->create([
        'path' => $existingPath,
        'name' => 'old.pdf',
        'mime' => 'application/pdf',
        'size' => 100,
    ]);

    $newFile = UploadedFile::fake()->image('new-image.png');

    /** @var UpdatePostProxy $proxy */
    $proxy = app(UpdatePostProxy::class);

    $result = $proxy->handle($user, $post, [
        'body' => '<p>New body</p>',
        'deleted_attachments' => [$existingAttachment->id],
        'files' => [$newFile],
    ]);

    expect($result)->toBeInstanceOf(PostData::class)
        ->and($post->fresh()->body)->toBe('<p>New body</p>')
        ->and($post->fresh()->attachments)->toHaveCount(1)
        ->and($post->fresh()->attachments->first()->name)->toBe('new-image.png');

    Storage::disk('public')->assertMissing($existingPath);
    Storage::disk('public')->assertExists("posts/{$post->uuid}/attachments/".$newFile->hashName());
});

it('забороняє оновлювати пост, який належить іншому користувачу', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $post = Post::factory()->for($owner)->create([
        'body' => '<p>Original</p>',
    ]);

    /** @var UpdatePostProxy $proxy */
    $proxy = app(UpdatePostProxy::class);

    expect(fn () => $proxy->handle($stranger, $post, ['body' => '<p>Hacked</p>']))
        ->toThrow(AuthorizationException::class);

    expect($post->fresh()->body)->toBe('<p>Original</p>');
});
