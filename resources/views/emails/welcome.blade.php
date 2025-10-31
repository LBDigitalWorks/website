<x-mail::message>
# Welcome to Elvarg Rebirth, {{ $user->name }}! ⚔️

Your email has been verified and your account is ready! We're thrilled to have you join our community.

<x-mail::panel>
🎮 **Your adventure begins now!**

Join thousands of players in the most exciting OSRS private server experience.
</x-mail::panel>

## Getting Started

<x-mail::button :url="url('/downloads')">
Download Game Client
</x-mail::button>

### What You Can Do Now:

**🔗 Link Your Character**
Connect your in-game account to this website to unlock all features.

**🗳️ Vote for Rewards**
Support the server and get free items by voting on top lists.

**🛒 Visit the Store**
Browse exclusive items and support server development.

**💬 Join Discord**
Connect with the community, get help, and stay updated.

<x-mail::panel>
**Pro Tip:** Link your in-game character on your [dashboard]({{ url('/dashboard') }}) to automatically claim donations and vote rewards!
</x-mail::panel>

---

## Quick Links

- [Dashboard]({{ url('/dashboard') }}) - Manage your account
- [Downloads]({{ url('/downloads') }}) - Get the client
- [Vote]({{ url('/vote') }}) - Earn rewards
- [Store]({{ url('/store') }}) - Browse items
- [Highscores]({{ url('/highscores') }}) - View rankings

---

We're excited to see you in-game!

Thanks,<br>
{{ config('app.name') }} Team
</x-mail::message>
