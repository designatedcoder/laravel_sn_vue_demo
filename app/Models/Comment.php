<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'post_id', 'body'])]
class Comment extends Model
{
    /**
     * @return BelongsTo<Post,Comment>
     */
    public function post(): BelongsTo {
        return $this->belongsTo(Post::class);
    }
    /**
     * @return BelongsTo<User,Comment>
     */
    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
