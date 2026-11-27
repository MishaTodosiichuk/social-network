<?php

namespace App\Repositories;

use App\Contracts\UserProfileRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Throwable;

class UserProfileRepository implements UserProfileRepositoryInterface
{
    /**
     * @throws Throwable
     */
    public function updateProfile(User $user, array $attributes): User
    {
        return DB::transaction(function () use ($user, $attributes): User {
            $user->fill($attributes);

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();

            return $user->fresh() ?? $user;
        });
    }
}
