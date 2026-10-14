<?php

namespace App\Concerns\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasProfilePhoto
{
    public function Avatar(): Attribute {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) =>
            $attributes['avatar']
                ? '/storage/images/avatars/'.$value
                : $this->defaultProfilePhotoUrl()
        );
    }

    /**
     * Get the default profile photo URL if no profile photo has been uploaded.
     *
     * @return string
     */
    protected function defaultProfilePhotoUrl()
    {
        return asset('/storage/images/defaults/default.png');
    }
}
