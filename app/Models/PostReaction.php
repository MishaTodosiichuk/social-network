<?php

namespace App\Models;

use App\Enums\ReactionTypeEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $post_id
 * @property ReactionTypeEnum $type
 * @property Carbon|null $created_at
 * @property-read Post $post
 * @property-read User $user
 */
#[Fillable(['user_id', 'post_id', 'type'])]
class PostReaction extends Model
{
    public const string CREATED_AT = 'created_at';

    public const null UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'type' => ReactionTypeEnum::class,
            'created_at' => 'datetime',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
