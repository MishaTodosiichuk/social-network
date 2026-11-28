<?php

use App\Models\Post;
use App\Models\PostAttachment;
use App\Models\User;
use App\Repositories\PostAttachmentRepository\PostAttachmentRepositoryInterface;
use App\Services\Post\PostAttachmentService\PostAttachmentServiceInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('видаляє збережені файли з диска якщо репозиторій повертає помилку', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    $firstFile = UploadedFile::fake()->image('first.jpg');
    $secondFile = UploadedFile::fake()->image('second.jpg');

    $repositoryMock = Mockery::mock(PostAttachmentRepositoryInterface::class);
    $repositoryMock->shouldReceive('createForPost')
        ->once()
        ->andReturn(Mockery::mock(PostAttachment::class));
    $repositoryMock->shouldReceive('createForPost')
        ->once()
        ->andThrow(new RuntimeException('DB insert failed'));

    app()->instance(PostAttachmentRepositoryInterface::class, $repositoryMock);

    /** @var PostAttachmentServiceInterface $attachmentService */
    $attachmentService = app(PostAttachmentServiceInterface::class);

    expect(fn () => $attachmentService->storeForPost($post, [$firstFile, $secondFile]))
        ->toThrow(RuntimeException::class, 'DB insert failed');

    expect(Storage::disk('public')->allFiles())->toBeEmpty();
});
