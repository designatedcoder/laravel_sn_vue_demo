<?php

namespace App\Http\Controllers\Social;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Post $post): RedirectResponse {
        $request->validate([
            'body' => ['required'],
        ]);

        // auth user cannot comment on non-friends posts
        // unless they are on our friend profile
        if (!auth()->user()->is_friends_with($request->profile) && $request->profile) {
            return back()->withErrors(['body' => 'You must be friends first!']);
        }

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
