<?php

namespace App\Actions\Social;

use App\Http\Requests\PostCommentFormRequest;
use App\Models\Post;
use App\Models\User;
use App\Notifications\SomeonePosted;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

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

            Inertia::flash('message', 'Successfully Posted!');

            return to_route('dashboard');
        } else {
            Post::create([
                'user_id' => auth()->id(),
                'body' => $request->body,
                'parent_id' => $request->profile,
            ]);

            Inertia::flash('message', 'Successfully Posted!');

            $user = User::where('id', $request->profile)->first();

            $user->notify(new SomeonePosted(auth()->user()));

            return to_route('profiles', $user->username);
        }
    }
}
