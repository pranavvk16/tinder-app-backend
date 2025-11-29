<x-mail::message>
# Popular User Alert

A user has reached a significant number of likes!

**User Name:** {{ $user->name }}
**User Email:** {{ $user->email }}
**Total Unique Likes:** {{ $likeCount }}

Please review this user's profile if necessary.

<x-mail::button :url="url('/admin/users/' . $user->id)">
View User Profile
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
