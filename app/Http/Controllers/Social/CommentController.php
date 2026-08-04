<?php

namespace App\Http\Controllers\Social;

use App\Http\Controllers\Controller;
use App\Models\Post;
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

        auth()->user()->comments()->create([
            'post_id' => $post->id,
            'body' => $request->body,
        ]);

        return back();
    }
}
