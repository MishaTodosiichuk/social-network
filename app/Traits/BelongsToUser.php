<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

trait BelongsToUser
{
    protected function isAuthor(User $user, Model $model): bool
    {
        $ownerId = $model->getAttribute('user_id');

        if (! is_int($ownerId) && ! is_string($ownerId)) {
            return false;
        }

        return (string) $ownerId === (string) $user->getAuthIdentifier();
    }
}
