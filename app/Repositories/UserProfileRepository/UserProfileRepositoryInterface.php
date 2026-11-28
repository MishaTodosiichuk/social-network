<?php

namespace App\Repositories\UserProfileRepository;

use App\Models\User;

interface UserProfileRepositoryInterface
{
    public function updateProfile(User $user, array $attributes): User;
}
