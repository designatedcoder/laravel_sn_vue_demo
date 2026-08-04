<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): Response {
        $posts = Post::with([
                'user:id,username,avatar',
                'comments.user:id,username,avatar'
            ])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return Inertia::render('Dashboard', [
            'posts' => $posts,
        ]);
    }
}
