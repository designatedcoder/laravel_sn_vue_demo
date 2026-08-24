<?php

namespace App\Concerns\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Http\RedirectResponse;

trait Likeable
{
    /**
     * @param mixed $query
     */
    public function hasLiked($query): bool {
        return (bool) $query->likes
            ->where('like', 1)
            ->where('likeable_id', $query->id)
            ->where('likeable_type', get_class($query))
            ->where('user_id', $this->id)
            ->count();
    }

    /**
     * @param mixed $query
     */
    public function hasDisliked($query): bool {
        return (bool) $query->likes
            ->where('dislike', 1)
            ->where('likeable_id', $query->id)
            ->where('likeable_type', get_class($query))
            ->where('user_id', $this->id)
            ->count();
    }

    /**
     * @param mixed $query
     */
    public function changeToDislike($query): void {
        $likes = $query->likes()
            ->where('like', 1)
            ->where('dislike', 0)
            ->where('user_id', $this->id)
            ->first();
        $likes->like -=1;
        $likes->dislike +=1;
        $likes->update();
    }

    /**
     * @param mixed $query
     */
    public function changeToLike($query): void {
        $likes = $query->likes()
            ->where('dislike', 1)
            ->where('like', 0)
            ->where('user_id', $this->id)
            ->first();
        $likes->like +=1;
        $likes->dislike -=1;
        $likes->update();
    }

    /**
     * @param mixed $query
     */
    public function like($query): RedirectResponse {
        if($this->id != $query->user_id && !$this->is_friends_with($query->user_id)) {
            return back();
        } else {
            if ($this->hasLiked($query)) return back();

            if($this->hasDisliked($query)) {
                $this->changeToLike($query);
            }
            else {
                $query->likes()->create([
                    'user_id' => $this->id,
                    'like' => 1,
                ]);
            }
            return back();
        }
    }

    /**
     * @param mixed $query
     */
    public function dislike($query): RedirectResponse {
        if($this->id != $query->user_id && !$this->is_friends_with($query->user_id)) {
            return back();
        } else {

            if ($this->hasDisliked($query)) return back();

            if($this->hasLiked($query)) {
                $this->changeToDislike($query);
            }
            else {
                $query->likes()->create([
                    'user_id' => $this->id,
                    'dislike' => 1,
                ]);
            }
            return back();
        }
    }

    /**
     *  ATTRIBUTES
     */
    public function likesCount(): Attribute {
        return new Attribute(
            get: fn () => $this->likes()->where('like', 1)
                ->where('likeable_id', $this->id)
                ->where('likeable_type', get_class($this))
                ->count()
        );
    }

    public function dislikesCount(): Attribute {
        return new Attribute(
            get: fn () => $this->likes()->where('dislike', 1)
                ->where('likeable_id', $this->id)
                ->where('likeable_type', get_class($this))
                ->count()
        );
    }

    public function userLiked(): Attribute {
        return new Attribute(
            get:  fn () => $this->likes
                ->where('user_id', auth()->id())
                ->where('like', 1)
                ->count()
        );
    }

    public function userDisliked(): Attribute {
        return new Attribute(
            get:  fn () => $this->likes
                ->where('user_id', auth()->id())
                ->where('dislike', 1)
                ->count()
        );
    }
}
