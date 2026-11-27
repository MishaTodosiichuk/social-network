<?php

namespace App\Contracts;

use App\Models\User;

interface UserProfileRepositoryInterface
{
    public function updateProfile(User $user, array $attributes): User;
}
