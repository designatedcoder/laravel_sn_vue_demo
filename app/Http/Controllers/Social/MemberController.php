<?php

namespace App\Http\Controllers\Social;

use App\Http\Controllers\Controller;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class MemberController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): Response {
        $members = User::where('id', '!=', auth()->id())
            ->inRandomOrder()
            ->get(['id', 'username', 'avatar']);

        return Inertia::render('Social/Members', [
            'members' => $members,
        ]);
    }
}
