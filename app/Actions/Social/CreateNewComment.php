<?php

namespace App\Actions\Social;

use App\Http\Requests\PostCommentFormRequest;
use App\Models\Post;
use App\Models\User;

class CreateNewComment
{
    /**
     * Create a new class instance.
     */
    public function class(PostCommentFormRequest $request, Post $post) {
        // auth user comments on other users profile
        auth()->user()->comments()->create([
            'post_id' => $post->id,
            'body' => $request->body,
        ]);

        // auth user comments on own dashboard
        if (!$request->profile) {
            return to_route('dashboard');
        }

        $profile = User::where('id', $request->profile)->first();

        return to_route('profiles', $profile->username);
    }
}
