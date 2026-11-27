<?php

namespace App\Contracts;

use App\Models\User;

interface ProfileImageInterface
{
    public function updateImages(User $user, array $files): void;
}
