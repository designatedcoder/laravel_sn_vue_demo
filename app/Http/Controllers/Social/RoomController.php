<?php

namespace App\Http\Controllers\Social;

use App\Events\NewChatEvent;
use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response {
        return Inertia::render('Social/Rooms/Index', [
            'rooms' => Room::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): void
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Room $room): RedirectResponse {
        $request->validate([
            'body' => ['required', 'string']
        ]);

        $message = auth()->user()->messages()->create([
            'room_id' => $room->id,
            'body' => $request->body,
        ]);

        broadcast(new NewChatEvent($message))->toOthers();

        return to_route('rooms.show', $room->slug);
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room): Response {
        $chatRoom = Room::with([
            'messages:id,user_id,room_id,body,created_at',
            'messages.user:id,username,avatar',
        ])->where('id', $room->id)
            ->first();

        return Inertia::render('Social/Rooms/Show', [
            'room' => $chatRoom,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $room): void
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room $room): RedirectResponse {
        /* dd([$request->all(), $room]); */
        if ($request->active_count <= 0) {
            $room->update([
                'currently_active' => 0
            ]);
        } else {
            $room->update([
                'currently_active' => $request->active_count
            ]);
        }

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room): void
    {
        //
    }
}
