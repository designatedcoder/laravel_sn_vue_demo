<?php

namespace App\Http\Controllers\Social;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\FriendRequestAccepted;
use App\Notifications\FriendRequestReceived;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class FriendController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response {
        $suggestions = User::where('id', '!=', auth()->id())
            ->whereNotIn('id', auth()->user()->friends_ids())
            ->inRandomOrder()
            ->take(6)
            ->get(['id', 'username', 'avatar']);

        return Inertia::render('Social/Friends/Index', [
            'friends' => auth()->user()->friends(),
            'suggestions' => $suggestions,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(User $user): RedirectResponse {
        auth()->user()->add_friend($user->id);

        // user sent request notification from auth user
        $user->notify(new FriendRequestReceived(auth()->user()));

        Inertia::flash('message', 'You\'re friendship request has been sent.');

        return to_route('profiles', $user->username);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): RedirectResponse {
        auth()->user()->deny_friend($user->id);

        Inertia::flash('message', 'Request has been deleted.');

        return to_route('profiles', $user->username);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(User $user): RedirectResponse {
        auth()->user()->accept_friend($user->id);

        // user received notification from auth user
        $user->notify(new FriendRequestAccepted(auth()->user()));

        Inertia::flash('message', 'You are now friends.');

        return to_route('profiles', $user->username);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse {
        auth()->user()->delete_friend($user->id);

        Inertia::flash('message', 'You are no longer friends.');

        return to_route('profiles', $user->username);
    }
}
