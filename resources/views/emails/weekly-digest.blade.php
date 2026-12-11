{{-- resources/views/emails/weekly-digest.blade.php --}}

@component('mail::message')

# Your weekly digest 📰

Hi {{ $user->name }},

Here's what happened on **{{ config('app.name') }}** this week.

---

@if($posts->isNotEmpty())

## Top posts this week

@foreach($posts as $post)

**[{{ $post->title }}]({{ route('posts.show', $post) }})**

{{ $post->excerpt_or_body }}

*By {{ $post->author->name }}
· {{ $post->reading_time_label }}
· {{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}
· {{ number_format($post->views_count) }} views*

---

@endforeach

@component('mail::button', ['url' => $postsUrl])
Read all posts
@endcomponent

@else

No new posts this week — but stay tuned, more is coming soon!

@component('mail::button', ['url' => $postsUrl])
Browse the archive
@endcomponent

@endif

You are receiving this because you have email notifications enabled.
You can [update your preferences]({{ route('profile.edit') }}) at any time.

Thanks,
**The {{ config('app.name') }} team**

@endcomponent