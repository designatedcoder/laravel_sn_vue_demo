<?php

namespace App\Http\Controllers\Social;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;

class LikeController extends Controller
{
    public function likePost(Post $post): RedirectResponse {
        return auth()->user()->like($post);
    }

    public function dislikePost(Post $post): RedirectResponse {
        return auth()->user()->dislike($post);
    }

    public function likeComment(Comment $comment): RedirectResponse {
        return auth()->user()->like($comment);
    }

    public function dislikeComment(Comment $comment): RedirectResponse {
        return auth()->user()->dislike($comment);
    }
}
