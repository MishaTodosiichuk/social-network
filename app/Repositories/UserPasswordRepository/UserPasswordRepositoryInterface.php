<?php

namespace App\Repositories\UserPasswordRepository;

use App\Models\User;

interface UserPasswordRepositoryInterface
{
    public function updatePassword(User $user, string $hashedPassword): User;
}
