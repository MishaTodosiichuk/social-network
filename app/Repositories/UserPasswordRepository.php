<?php

namespace App\Repositories;

use App\Contracts\UserPasswordRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Throwable;

class UserPasswordRepository implements UserPasswordRepositoryInterface
{
    /**
     * @throws Throwable
     */
    public function updatePassword(User $user, string $hashedPassword): User
    {
        return DB::transaction(function () use ($user, $hashedPassword): User {
            $user->forceFill([
                'password' => $hashedPassword,
            ])->save();

            return $user->fresh() ?? $user;
        });
    }
}
