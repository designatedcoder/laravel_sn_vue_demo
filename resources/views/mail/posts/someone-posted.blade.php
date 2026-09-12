<x-mail::message>
# Someone Posted

**@{{ $user->username }}** has posted on your timeline.

<x-mail::button :url="$url">
Go see what they wrote
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
