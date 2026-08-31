<?php

namespace App\Concerns\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasHumanTime
{
    public function humanTime(): Attribute {
        return Attribute::make(
            get: fn() => $this->created_at->diffForHumans()
        );
    }
}
