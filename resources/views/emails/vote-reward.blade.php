<x-mail::message>
# Your Vote Rewards are Ready! 🗳️

Thank you for voting, **{{ $username }}**!

Your support helps Elvarg Rebirth grow and reach more players. As a token of our appreciation, your rewards are ready to claim!

<x-mail::panel>
**Vote Summary**

**Total Votes:** {{ $voteCount }}
**Reward Amount:** {{ $rewardAmount }} Vote Tickets
**Ready to Claim:** Yes ✅
</x-mail::panel>

## How to Claim Your Rewards

@if($voteCount > 0)
Log into the game with character **{{ $username }}** and type the command:

```
::claimvotes
```

Your vote tickets will be automatically added to your inventory!
@endif

<x-mail::button :url="url('/vote')">
Vote Again
</x-mail::button>

---

## Vote Benefits

Every vote you cast helps the server in multiple ways:

✨ **Helps us rank higher** on top lists
🎁 **Earns you free rewards**
👥 **Brings more players to the server**
💪 **Supports server development**

<x-mail::panel>
**Pro Tip:** You can vote on multiple sites every day to maximize your rewards! Check the [Vote Page]({{ url('/vote') }}) to see all available sites.
</x-mail::panel>

---

## Keep Voting!

Vote every day to earn more rewards and help the server grow!

- Vote daily on all available sites
- Share Elvarg with friends
- Join our Discord community
- Leave reviews on voting sites

---

Thanks for being an awesome part of our community!

Best regards,<br>
{{ config('app.name') }} Team
</x-mail::message>
