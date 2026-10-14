<?php

namespace App\Concerns\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
    * Update the user's profile photo
    *
    * @params string $photo
    * @params string $storagePath
    * @return void
    */
    public function updateProfilePhoto($photo, $storagePath = 'images/avatars') {
        tap($this->avatar, function() use($photo, $storagePath) {
            if ($this->avatar != $this->defaultProfilePhotoUrl()) {
                $currentImg = public_path($this->avatar);

                if (file_exists($currentImg)) {
                    unlink($currentImg);
                }
            }

            $exploded = explode(',', $photo);
            $decoded = Str::fromBase64($exploded[1]);
            $fileName = Str::uuid().'.'.'jpg';

            $this->forceFill([
                'avatar' => $fileName,
            ]);

            Storage::disk('public')->put($storagePath.'/'.$fileName, $decoded);
        });
    }

    /**
    * Delete the user's profile photo
    *
    * @return void
    */
    public function deleteProfilePhoto() {
        if (is_null($this->avatar)) {
            return;
        }

        if ($this->avatar != $this->defaultProfilePhotoUrl()) {
            $currentImg = public_path($this->avatar);

            if (file_exists($currentImg)) {
                unlink($currentImg);
            }
        }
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
