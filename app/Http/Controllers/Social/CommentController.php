<?php

namespace App\Http\Controllers\Social;

use App\Actions\Social\CreateNewComment;
use App\Http\Controllers\Controller;
use App\Http\Requests\PostCommentFormRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(PostCommentFormRequest $request, Post $post, CreateNewComment $newComment): RedirectResponse {

        // auth user cannot comment on non-friends posts
        // unless they are on our friend profile
        if (!auth()->user()->is_friends_with($request->profile) && $request->profile) {
            return back()->withErrors(['body' => 'You must be friends first!']);
        }

        $newComment->create($request, $post);

        return back();
    }
}
