<?php

namespace App\Models;

use App\Concerns\Traits\HasHumanTime;
use App\Concerns\Traits\Likeable;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable(['user_id', 'post_id', 'body'])]
#[Appends(['likes_count', 'dislikes_count', 'user_liked', 'user_disliked', 'human_time'])]
class Comment extends Model
{
    use Likeable, HasHumanTime;

    /**
     * @return MorphMany<Like,Comment>
     */
    public function likes(): MorphMany {
        return $this->morphMany(Like::class, 'likeable');
    }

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
