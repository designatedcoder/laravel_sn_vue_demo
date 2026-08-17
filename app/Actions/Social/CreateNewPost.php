<?php

namespace App\Actions\Social;

use App\Http\Requests\PostCommentFormRequest;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class CreateNewPost
{
    /**
     * Create a new class instance.
     */
    public function create(PostCommentFormRequest $request): RedirectResponse {
        // auth users to own profile/dashboard
        if (!$request->profile) {
            auth()->user()->posts()->create([
                'body' => $request->body
            ]);

            return to_route('dashboard');
        } else {
            Post::create([
                'user_id' => auth()->id(),
                'body' => $request->body,
                'parent_id' => $request->profile,
            ]);

            $user = User::where('id', $request->profile)->first();

            return to_route('profiles', $user->username);
        }
    }
}
