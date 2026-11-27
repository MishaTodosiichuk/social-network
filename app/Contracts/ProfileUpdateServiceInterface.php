<?php

namespace App\Contracts;

use App\Models\User;

interface ProfileUpdateServiceInterface
{
    public function update(User $user, array $data): User;
}
