<?php

namespace App\Services\Profile\PasswordUpdateService;

use App\Models\User;

interface PasswordUpdateServiceInterface
{
    public function update(User $user, string $plainPassword): User;
}
