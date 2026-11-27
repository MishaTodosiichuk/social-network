<?php

namespace App\Contracts;

use App\Models\User;

interface PasswordUpdateServiceInterface
{
    public function update(User $user, string $plainPassword): User;
}
