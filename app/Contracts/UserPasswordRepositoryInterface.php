<?php

namespace App\Contracts;

use App\Models\User;

interface UserPasswordRepositoryInterface
{
    public function updatePassword(User $user, string $hashedPassword): User;
}
