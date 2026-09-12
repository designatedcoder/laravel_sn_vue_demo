<x-mail::message>
# Friend Request Received

**You have received a new friend request from:**

**Name:** {{ $user->name }}

**Username:** {{ $user->username }}

<x-mail::button :url="$url">
Visit their profile
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
