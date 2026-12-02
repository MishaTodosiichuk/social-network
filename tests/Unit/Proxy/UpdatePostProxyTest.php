<?php

use App\Data\PostData;
use App\Models\Post;
use App\Models\User;
use App\Proxy\Post\UpdatePostProxy\UpdatePostProxy;
use App\Services\Post\PostAttachmentService\PostAttachmentServiceInterface;
use App\Services\Post\PostService\PostServiceInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

it('оновлює пост, видаляє вибрані вкладення, зберігає нові файли та оновлює звʼязок вкладень', function () {
    $user = new User;
    $user->id = 10;

    $post = Mockery::mock(Post::class)->makePartial();
    $post->id = 55;
    $post->user_id = 10;
    $post->body = 'Updated body';

    $updatedPost = Mockery::mock(Post::class)->makePartial();
    $updatedPost->id = 55;
    $updatedPost->user_id = 10;
    $updatedPost->body = 'Updated body';

    $file = UploadedFile::fake()->image('photo.jpg');
    $data = [
        'body' => 'Updated body',
        'deleted_attachments' => ['att-1', 'att-2'],
        'files' => [$file],
    ];

    $postService = Mockery::mock(PostServiceInterface::class);
    $attachmentService = Mockery::mock(PostAttachmentServiceInterface::class);

    DB::shouldReceive('transaction')
        ->once()
        ->andReturnUsing(fn (callable $callback) => $callback());

    $postService->shouldReceive('update')
        ->once()
        ->with($user, $post, $data)
        ->andReturn($updatedPost);

    $attachmentService->shouldReceive('deleteAttachmentsByIds')
        ->once()
        ->with($updatedPost, ['att-1', 'att-2']);

    $attachmentService->shouldReceive('storeForPost')
        ->once()
        ->with($updatedPost, [$file]);

    $updatedPost->shouldReceive('unsetRelation')
        ->once()
        ->with('attachments');

    $updatedPost->shouldReceive('load')
        ->once()
        ->with(['user', 'attachments'])
        ->andReturn($updatedPost);

    $proxy = new UpdatePostProxy($postService, $attachmentService);
    $result = $proxy->handle($user, $post, $data);

    expect($result)->toBeInstanceOf(PostData::class);
});

it('пропускає видалення вкладень і завантаження файлів, якщо необовʼязкові поля порожні або відсутні', function () {
    $user = new User;
    $user->id = 10;

    $updatedPost = Mockery::mock(Post::class)->makePartial();
    $updatedPost->id = 55;
    $updatedPost->user_id = 10;
    $updatedPost->body = 'Only body updated';

    $postService = Mockery::mock(PostServiceInterface::class);
    $attachmentService = Mockery::mock(PostAttachmentServiceInterface::class);

    DB::shouldReceive('transaction')
        ->once()
        ->andReturnUsing(fn (callable $callback) => $callback());

    $postService->shouldReceive('update')
        ->once()
        ->with($user, $updatedPost, ['body' => 'Only body updated'])
        ->andReturn($updatedPost);

    $attachmentService->shouldNotReceive('deleteAttachmentsByIds');
    $attachmentService->shouldNotReceive('storeForPost');

    $updatedPost->shouldReceive('unsetRelation')
        ->once()
        ->with('attachments');

    $updatedPost->shouldReceive('load')
        ->once()
        ->with(['user', 'attachments'])
        ->andReturn($updatedPost);

    $proxy = new UpdatePostProxy($postService, $attachmentService);
    $result = $proxy->handle($user, $updatedPost, ['body' => 'Only body updated']);

    expect($result)->toBeInstanceOf(PostData::class);
});

it('відкочує транзакцію та прокидає виняток, якщо під час оновлення сталася помилка', function () {
    $user = new User;
    $user->id = 10;

    $post = new Post;
    $post->id = 55;
    $post->user_id = 10;

    $postService = Mockery::mock(PostServiceInterface::class);
    $attachmentService = Mockery::mock(PostAttachmentServiceInterface::class);

    $postService->shouldReceive('update')
        ->once()
        ->andThrow(new RuntimeException('Update failed'));

    $attachmentService->shouldNotReceive('deleteAttachmentsByIds');
    $attachmentService->shouldNotReceive('storeForPost');

    $proxy = new UpdatePostProxy($postService, $attachmentService);

    expect(fn () => $proxy->handle($user, $post, ['body' => 'New']))
        ->toThrow(RuntimeException::class, 'Update failed');
});
