<?php

namespace App\Http\Controllers\Social;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class UserProfileController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(User $user): RedirectResponse|Response {
        if ($user->id == auth()->id()) {
            return to_route('dashboard');
        }

        $profile = User::where('id', $user->id)
            ->first(['id', 'avatar', 'username']);

        $posts = Post::with([
                'user:id,username,avatar',
                'comments.user:id,username,avatar'
            ])
            ->where(function (Builder $query) use ($user) {
                return $query->where('user_id', $user->id) // if profile user has posted on own profile
                    ->where('parent_id', null)
                    ->orWhere('user_id', $user->friends_ids()) // or if friend has posted on user profile
                    ->where('parent_id', $user->id);
            })
            ->latest()
            ->get();

        return Inertia::render('Social/UserProfile', [
            'profile' => $profile,
            'posts' => $posts,
            'isFriendsWith' => auth()->user()->is_friends_with($user->id),
            'friendRequestSentTo' => auth()->user()->has_pending_friend_request_sent_to($user->id),
            'friendRequestSentFrom' => auth()->user()->has_pending_friend_request_from($user->id),
        ]);
    }
}
