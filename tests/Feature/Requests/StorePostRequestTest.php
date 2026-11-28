<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('створює пост через HTTP-запит та додає банер у сесію', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $file = UploadedFile::fake()->image('post.jpg');

    $response = $this
        ->actingAs($user)
        ->post(route('post.store'), [
            'body' => 'Новий пост через контролер',
            'files' => [$file],
        ]);

    $response->assertRedirect(route('home'));
    $response->assertSessionHas('banner');

    $this->assertDatabaseHas('posts', [
        'user_id' => $user->id,
        'body' => 'Новий пост через контролер',
    ]);

    $this->assertDatabaseCount('post_attachments', 1);
});

it('відхиляє недозволений формат файлу під час створення поста', function () {
    $user = User::factory()->create();
    $invalidFile = UploadedFile::fake()->create('malware.exe', 100, 'application/x-msdownload');

    $response = $this
        ->actingAs($user)
        ->post(route('post.store'), [
            'body' => 'Пост із невалідним файлом',
            'files' => [$invalidFile],
        ]);

    $response->assertSessionHasErrors(['files.0']);
});
