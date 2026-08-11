<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['friend_requester', 'user_requested', 'status'])]
class Friend extends Model
{
    //
}
