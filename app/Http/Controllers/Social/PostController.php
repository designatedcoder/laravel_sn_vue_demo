<?php

namespace App\Http\Controllers\Social;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): RedirectResponse {
        $request->validate([
            'body' => ['required'],
        ]);

        // auth user cannot post on
        // non-friends profile
        if (!auth()->user()->is_friends_with($request->profile) && $request->profile) {
            return back()->withErrors(['body' => 'You must be friends first!']);
        }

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
