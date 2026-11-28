<?php

namespace App\Services\Profile\ProfileImageService;

use App\Models\User;

interface ProfileImageServiceInterface
{
    public function updateImages(User $user, array $files): void;
}
