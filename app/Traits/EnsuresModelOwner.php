<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;

trait EnsuresModelOwner
{
    protected function ensureOwner(
        User $user,
        Model $model,
        string $message = 'You do not own this resource.',
        string $ownerColumn = 'user_id',
    ): void {
        $ownerId = $model->getAttribute($ownerColumn);

        if ($ownerId === null || (string) $ownerId !== (string) $user->getAuthIdentifier()) {
            throw new AuthorizationException($message);
        }
    }
}
