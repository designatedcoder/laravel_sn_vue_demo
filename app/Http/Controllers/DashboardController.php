<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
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
            ->where(function (Builder $query) {
                return $query->where('user_id', auth()->id()) // if auth user has posted on own profile
                    ->where('parent_id', null)
                    ->orWhere('user_id', auth()->user()->friends_ids()) // or if friend has posted on auth user profile
                    ->where('parent_id', auth()->id());
            })
            ->latest()
            ->get();

        return Inertia::render('Dashboard', [
            'posts' => $posts,
        ]);
    }
}
