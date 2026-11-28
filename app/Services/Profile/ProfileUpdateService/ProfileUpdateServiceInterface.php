<?php

namespace App\Services\Profile\ProfileUpdateService;

use App\Models\User;

interface ProfileUpdateServiceInterface
{
    public function update(User $user, array $data): User;
}
