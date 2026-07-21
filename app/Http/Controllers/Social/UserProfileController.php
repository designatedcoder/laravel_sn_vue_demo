<?php

namespace App\Http\Controllers\Social;

use App\Http\Controllers\Controller;
use App\Models\User;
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

        return Inertia::render('Social/UserProfile', [
            'profile' => $profile,
        ]);
    }
}
