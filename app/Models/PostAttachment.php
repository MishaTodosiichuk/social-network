<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $path
 * @property string $mime
 * @property int $size
 * @property int $post_id
 * @property int $created_by
 * @property Carbon|null $created_at
 * @property-read Post $post
 * @property-read User $creator
 */
#[Fillable(['name', 'path', 'mime', 'size', 'post_id', 'created_by'])]
class PostAttachment extends Model
{
    public const string CREATED_AT = 'created_at';

    public const null UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
