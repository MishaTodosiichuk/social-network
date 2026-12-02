<?php

use App\Models\Post;
use App\Models\PostAttachment;
use App\Models\User;
use App\Services\Post\PostAttachmentService\PostAttachmentServiceInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('зберігає завантажені файли у сховище та створює записи вкладень для поста', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    $image = UploadedFile::fake()->image('photo.jpg');
    $content = str_repeat('a', 256000);
    $document = UploadedFile::fake()->createWithContent('report.pdf', $content);

    /** @var PostAttachmentServiceInterface $service */
    $service = app(PostAttachmentServiceInterface::class);

    $service->storeForPost($post, [$image, $document]);

    $post->load('attachments');

    expect($post->attachments)->toHaveCount(2);

    $storedImage = $post->attachments->firstWhere('name', 'photo.jpg');
    $storedDoc = $post->attachments->firstWhere('name', 'report.pdf');

    expect($storedImage)->not->toBeNull()
        ->and($storedImage?->path)->toBe("posts/{$post->uuid}/attachments/".$image->hashName())
        ->and($storedImage?->mime)->toStartWith('image/');

    expect($storedDoc)->not->toBeNull()
        ->and($storedDoc?->path)->toBe("posts/{$post->uuid}/attachments/".$document->hashName())
        ->and($storedDoc?->size)->toBe(256000);

    Storage::disk('public')->assertExists($storedImage?->path);
    Storage::disk('public')->assertExists($storedDoc?->path);
});

it('ігнорує невалідні елементи масиву і нічого не записує, якщо немає UploadedFile', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    /** @var PostAttachmentServiceInterface $service */
    $service = app(PostAttachmentServiceInterface::class);

    $service->storeForPost($post, ['not-a-file', null, 123]);

    expect($post->attachments()->count())->toBe(0);
    Storage::disk('public')->assertDirectoryEmpty("posts/{$post->uuid}/attachments");
});

it('видаляє вже збережені файли зі сховища, якщо під час створення вкладення сталася помилка', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    $firstFile = UploadedFile::fake()->image('first.jpg');
    $firstExpectedPath = "posts/{$post->uuid}/attachments/".$firstFile->hashName();

    $failingFile = Mockery::mock(UploadedFile::class);
    $failingFile->shouldReceive('store')
        ->once()
        ->andThrow(new RuntimeException('Disk write failed'));

    /** @var PostAttachmentServiceInterface $service */
    $service = app(PostAttachmentServiceInterface::class);

    expect(fn () => $service->storeForPost($post, [$firstFile, $failingFile]))
        ->toThrow(RuntimeException::class, 'Disk write failed');

    Storage::disk('public')->assertMissing($firstExpectedPath);
    expect($post->attachments()->count())->toBe(0);
});

it('видаляє вказані вкладення поста з диска та бази даних', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    $fileToDelete = UploadedFile::fake()->create('delete-me.txt', 10, 'text/plain');
    $pathToDelete = $fileToDelete->store("posts/{$post->uuid}/attachments", 'public');

    $fileToKeep = UploadedFile::fake()->create('keep-me.txt', 10, 'text/plain');
    $pathToKeep = $fileToKeep->store("posts/{$post->uuid}/attachments", 'public');

    /** @var PostAttachment $attachmentToDelete */
    $attachmentToDelete = $post->attachments()->create([
        'path' => $pathToDelete,
        'name' => 'delete-me.txt',
        'mime' => 'text/plain',
        'size' => 10240,
    ]);

    /** @var PostAttachment $attachmentToKeep */
    $attachmentToKeep = $post->attachments()->create([
        'path' => $pathToKeep,
        'name' => 'keep-me.txt',
        'mime' => 'text/plain',
        'size' => 10240,
    ]);

    /** @var PostAttachmentServiceInterface $service */
    $service = app(PostAttachmentServiceInterface::class);

    $service->deleteAttachmentsByIds($post, [$attachmentToDelete->id]);

    Storage::disk('public')->assertMissing($pathToDelete);
    Storage::disk('public')->assertExists($pathToKeep);

    $this->assertModelMissing($attachmentToDelete);
    $this->assertModelExists($attachmentToKeep);
});

it('не видаляє вкладення іншого поста навіть якщо передано його id', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();
    $otherPost = Post::factory()->for($user)->create();

    $otherFile = UploadedFile::fake()->create('other.pdf', 50, 'application/pdf');
    $otherPath = $otherFile->store("posts/{$otherPost->uuid}/attachments", 'public');

    /** @var PostAttachment $otherAttachment */
    $otherAttachment = $otherPost->attachments()->create([
        'path' => $otherPath,
        'name' => 'other.pdf',
        'mime' => 'application/pdf',
        'size' => 51200,
    ]);

    /** @var PostAttachmentServiceInterface $service */
    $service = app(PostAttachmentServiceInterface::class);

    $service->deleteAttachmentsByIds($post, [$otherAttachment->id]);

    Storage::disk('public')->assertExists($otherPath);
    $this->assertModelExists($otherAttachment);
});
