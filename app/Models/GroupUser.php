<?php

namespace App\Models;

use App\Enums\GroupRoleEnum;
use App\Enums\StatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'group_id', 'role', 'status', 'token', 'token_expire_date', 'token_used_at'])]
class GroupUser extends Model
{
    public const string CREATED_AT = 'created_at';

    public const null UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'role' => GroupRoleEnum::class,
            'status' => StatusEnum::class,
            'token_expire_date' => 'datetime',
            'token_used_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }
}
