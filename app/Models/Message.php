<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'room_id', 'body'])]
class Message extends Model
{
    /**
     * @return BelongsTo<User,Message>
     */
    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Room,Message>
     */
    public function room(): BelongsTo {
        return $this->belongsTo(Room::class);
    }
}
