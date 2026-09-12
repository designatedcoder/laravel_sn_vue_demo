<x-mail::message>
# Friend Request Accepted

**You're friend request has been accepted by:**

**Name:** {{ $user->name }}

**Username:** {{ $user->username }}

<x-mail::button :url="$url">
Visit their profile
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>

