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

        Post::create([
            'user_id' => auth()->id(),
            'body' => $request->body,
        ]);

        return back();
    }
}
