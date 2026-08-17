<?php

namespace App\Http\Controllers\Social;

use App\Actions\Social\CreateNewPost;
use App\Http\Controllers\Controller;
use App\Http\Requests\PostCommentFormRequest;
use Illuminate\Http\RedirectResponse;

class PostController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(PostCommentFormRequest $request, CreateNewPost $newPost): RedirectResponse {

        // auth user cannot post on
        // non-friends profile
        if (!auth()->user()->is_friends_with($request->profile) && $request->profile) {
            return back()->withErrors(['body' => 'You must be friends first!']);
        }

        $newPost->create($request);

        return back();
    }
}
