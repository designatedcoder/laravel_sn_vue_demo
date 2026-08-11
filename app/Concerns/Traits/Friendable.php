<?php

namespace App\Concerns\Traits;

use App\Models\Friend;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;

trait Friendable
{
        /**
     *  GRABS ALL AUTH USER'S FRIENDS.
     */
    public function friends(): array {
        $friends = [];
        $f1 = Friend::where('status', 1)
            ->where('friend_requester', $this->id)
            ->get();
        foreach ($f1 as $friendship) {
            array_push($friends, User::find($friendship->user_requested));
        }
        $friends2 = [];
        $f2 = Friend::where('status', 1)
            ->where('user_requested', $this->id)
            ->get();
        foreach ($f2 as $friendship) {
            array_push($friends2, User::find($friendship->friend_requester));
        }
        return array_merge($friends, $friends2);
    }

    /**
     *  LISTS ANY PENDING FRIEND REQUESTS SENT TO AUTH USER.
     */
    public function pending_friend_requests(): array {
        $users = [];
        $friendships = Friend::where('status', 0)
            ->where('user_requested', $this->id)
            ->get();
        foreach ($friendships as $friendship) {
            array_push($users, User::find($friendship->friend_requester));
        }
        return $users;
    }

    /**
     *  COLLECTS ALL IDs OF AUTH USER FRIENDS.
     */
    public function friends_ids(): array {
        return collect($this->friends())->pluck('id')->toArray();
    }

    /**
     *  CHECKS IF AUTH USER IS FRIENDS WITH SPECIFIC USER.
     */
    public function is_friends_with($id): bool {
        return (in_array($id, $this->friends_ids())) ? 1 : 0 ;
    }

    /**
     *  COLLECTS ALL IDs OF PENDING FRIENDS SENT TO AUTH USER.
     */
    public function pending_friend_requests_ids(): array {
		return collect($this->pending_friend_requests())->pluck('id')->toArray();
    }

    /**
     *  CHECKS FOR ALL PENDING FRIEND REQUESTS SENT FROM AUTH USER.
     */
    public function pending_friend_requests_sent(): array {
		$users = [];
		$friendships = Friend::where('status', 0)
            ->where('friend_requester', $this->id)
            ->get();
        foreach ($friendships as $friendship) {
			array_push($users, User::find($friendship->user_requested));
        }
		return $users;
	}

    /**
     *  COLLECTS ALL PENDING FRIEND REQUEST USER IDs SENT FROM AUTH USER.
     */
	public function pending_friend_requests_sent_ids(): array {
		return collect($this->pending_friend_requests_sent())->pluck('id')->toArray();
	}

    /**
     *  CHECKS FOR PENDING FRIEND REQUEST SENT TO AUTH USER FROM SPECIFIC USER IDs.
     */
	public function has_pending_friend_request_from($user_id): bool {
        return (in_array($user_id, $this->pending_friend_requests_ids())) ? 1 : 0 ;
    }

    /**
     *  CHECKS FOR PENDING FRIEND REQUEST SENT TO SPECIFIC USER IDs FROM AUTH USER.
     */
    public function has_pending_friend_request_sent_to($user_id): bool {
        return (in_array($user_id, $this->pending_friend_requests_sent_ids())) ? 1 : 0 ;
    }

    /**
     *  AUTH USER CAN SEND FRIEND REQUEST BUT NOT TO SELF,
     *  FRIENDS, ALREADY SENT REQUESTS, OR PENDING FROM SENT REQUESTS.
     */
    public function add_friend($user_requested_id): int|string {
        // string returns are for clarity on what they do
        switch ($user_requested_id) {
            case $this->id === $user_requested_id;
                return "can't add yourself";
                break;

            case $this->is_friends_with($user_requested_id) === true;
                return "already friends";
                break;

            case $this->has_pending_friend_request_sent_to($user_requested_id) === true;
                return "already sent a friend request";
                break;

            case $this->has_pending_friend_request_from($user_requested_id) === true;
                return $this->accept_friend($user_requested_id);
                break;
        }

        $friendship = Friend::create([
            'friend_requester' => $this->id,
            'user_requested' => $user_requested_id
        ]);

        return $friendship ? true : false;
    }

    /**
     *  AUTH USER CAN ACCEPT FRIEND REQUEST BUT NOT
     *  FROM SELF/FRIENDS AND FRIENDSHIP STATUS GETS UPDATED.
     */
    public function accept_friend($requester): int {
        if($this->has_pending_friend_request_from($requester) === false) {
            return false;
        }

        $friendship = Friend::where('friend_requester', $requester)
            ->where('user_requested', $this->id)
            ->first();

        if($friendship) {
            $friendship->update([
                'status' => 1
            ]);
            return true;
        } else {
            return false;
        }
    }

    /**
     *  AUTH USER CAN DENY FRIEND REQUEST BUT NOT OF SELF/FRIENDS AND FRIENDSHIP STATUS GETS DELETED.
     */
    public function deny_friend($requester): int {
        if($this->has_pending_friend_request_from($requester) === false) {
            return false;
        }
        $friendship = Friend::where('friend_requester', $requester)
            ->where('user_requested', $this->id)
            ->first();
        if($friendship) {
            $friendship->delete();
            return true;
        } else {
            return false;
        }
    }

    /**
     *  AUTH USER CAN UNFRIEND NO MATTER WHO INITIATED/ACCEPTED FRIENDSHIP,
     *  AND FRIENDSHIP STATUS GETS DELETED.
     */
    public function delete_friend($user_requested_id): int {
		if($this->id === $user_requested_id) {
            return false;
        }
		if($this->is_friends_with($user_requested_id) === true) {
            $Friendship1 = Friend::where('friend_requester', $user_requested_id)
                ->where('user_requested', $this->id)
                ->first();

            if ($Friendship1) {
                $Friendship1->delete();
            }

            $Friendship2 = Friend::where('user_requested', $user_requested_id)
                ->where('friend_requester', $this->id)
                ->first();

            if ($Friendship2) {
                $Friendship2->delete();
            }
        }
        return false;
    }

    /**
     * IS FRIENDS WITH ATTRIBUTE
     */
    public function isFriendsWith(): Attribute {
        return Attribute::make(
            get: fn() => auth()->user()->is_friends_with($this->id) == true ?? false,
        );
    }
}
