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
        $members = Inertia::scroll(fn () => User::where('id', '!=', auth()->id())
                ->select('id', 'username', 'avatar')
                ->inRandomOrder()
                ->paginate(24));

        return Inertia::render('Social/Members', [
            'members' => $members,
        ]);
    }
}
