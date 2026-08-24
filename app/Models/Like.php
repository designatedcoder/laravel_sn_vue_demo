<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['user_id', 'like', 'dislike', 'likeable_id', 'likeable_type'])]
class Like extends Model
{
    /**
     * @return MorphTo<Model,Like>
     */
    public function likeable(): MorphTo {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo<User,Like>
     */
    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
