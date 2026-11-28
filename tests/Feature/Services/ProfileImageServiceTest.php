<?php

use App\Models\User;
use App\Services\Profile\ProfileImageService\ProfileImageServiceInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->profileImages = app(ProfileImageServiceInterface::class);
});

test('зберігає обкладинку та аватар у папках uuid користувача й оновлює шляхи', function () {
    $user = User::factory()->create([
        'cover_path' => null,
        'avatar_path' => null,
    ]);

    $cover = UploadedFile::fake()->image('cover.jpg', 1200, 400);
    $avatar = UploadedFile::fake()->image('avatar.png', 400, 400);

    $this->profileImages->updateImages($user, [
        'cover' => $cover,
        'avatar' => $avatar,
    ]);

    $user->refresh();

    expect($user->cover_path)->not->toBeNull()
        ->and($user->avatar_path)->not->toBeNull()
        ->and($user->cover_path)->toStartWith("profiles/{$user->uuid}/covers/")
        ->and($user->avatar_path)->toStartWith("profiles/{$user->uuid}/avatars/");

    Storage::disk('public')->assertExists($user->cover_path);
    Storage::disk('public')->assertExists($user->avatar_path);
});

test('видаляє старі файли обкладинки та аватара після заміни', function () {
    $user = User::factory()->create();

    $oldCoverPath = "profiles/{$user->uuid}/covers/old-cover.jpg";
    $oldAvatarPath = "profiles/{$user->uuid}/avatars/old-avatar.png";

    Storage::disk('public')->put($oldCoverPath, 'old cover content');
    Storage::disk('public')->put($oldAvatarPath, 'old avatar content');

    $user->updateProfileImagePaths([
        'cover' => $oldCoverPath,
        'avatar' => $oldAvatarPath,
    ]);

    $this->profileImages->updateImages($user, [
        'cover' => UploadedFile::fake()->image('new-cover.jpg'),
        'avatar' => UploadedFile::fake()->image('new-avatar.png'),
    ]);

    $user->refresh();

    Storage::disk('public')->assertMissing($oldCoverPath);
    Storage::disk('public')->assertMissing($oldAvatarPath);
    Storage::disk('public')->assertExists($user->cover_path);
    Storage::disk('public')->assertExists($user->avatar_path);
});

test('оновлює лише передане зображення і не чіпає інше', function () {
    $existingAvatar = 'profiles/test-uuid/avatars/keep-me.png';
    Storage::disk('public')->put($existingAvatar, 'existing avatar');

    $user = User::factory()->create([
        'uuid' => 'test-uuid',
        'cover_path' => null,
        'avatar_path' => $existingAvatar,
    ]);

    $this->profileImages->updateImages($user, [
        'cover' => UploadedFile::fake()->image('cover.jpg'),
        'avatar' => null,
    ]);

    $user->refresh();

    expect($user->cover_path)->toStartWith('profiles/test-uuid/covers/')
        ->and($user->avatar_path)->toBe($existingAvatar);

    Storage::disk('public')->assertExists($user->cover_path);
    Storage::disk('public')->assertExists($existingAvatar);
});

test('нічого не робить якщо файли не передано', function () {
    $user = User::factory()->create([
        'cover_path' => null,
        'avatar_path' => null,
    ]);

    $this->profileImages->updateImages($user, []);

    $user->refresh();

    expect($user->cover_path)->toBeNull()
        ->and($user->avatar_path)->toBeNull();

    expect(Storage::disk('public')->allFiles())->toBeEmpty();
});

test('ігнорує значення які не є екземпляром UploadedFile', function () {
    $user = User::factory()->create([
        'cover_path' => null,
        'avatar_path' => null,
    ]);

    $this->profileImages->updateImages($user, [
        'cover' => 'not-a-file',
        'avatar' => 123,
    ]);

    $user->refresh();

    expect($user->cover_path)->toBeNull()
        ->and($user->avatar_path)->toBeNull();
});
