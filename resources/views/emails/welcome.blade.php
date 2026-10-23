{{-- resources/views/emails/welcome.blade.php --}}

@component('mail::message')

# Welcome to {{ config('app.name') }}, {{ $user->name }}! 👋

We're glad you're here. Your account is ready and you can start
reading and writing posts right away.

@component('mail::button', ['url' => $dashboardUrl, 'color' => 'primary'])
Go to Dashboard
@endcomponent

---

**Here's what you can do:**

- 📖 **Read** — browse the latest posts from our community
- ✍️ **Write** — share your own knowledge and ideas
- 💬 **Comment** — join the conversation on any post

@component('mail::button', ['url' => $postsUrl, 'color' => 'success'])
Browse Posts
@endcomponent

If you have any questions, just reply to this email.

Thanks,
**The {{ config('app.name') }} team**

@component('mail::subcopy')
If you didn't create an account, you can safely ignore this email.
@endcomponent

@endcomponent