<?php

namespace App\Concerns\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasProfilePhoto
{
    public function Avatar(): Attribute {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) =>
            $attributes['avatar'] = asset('/storage/images/defaults/default.png') ??
                $attributes['avatar'] = asset('/storage/images/avatars/'.$value)
        );
    }
}
