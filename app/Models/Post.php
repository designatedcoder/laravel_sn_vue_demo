<?php

namespace App\Models;

use App\Concerns\Traits\HasHumanTime;
use App\Concerns\Traits\Likeable;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable(['user_id', 'parent_id', 'body'])]
#[Appends(['likes_count', 'dislikes_count', 'user_liked', 'user_disliked', 'human_time'])]
class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory, Likeable, HasHumanTime;

    /**
     * @return MorphMany<Like,Comment>
     */
    public function likes(): MorphMany {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function comments(): HasMany {
        return $this->hasMany(Comment::class)->latest();
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
