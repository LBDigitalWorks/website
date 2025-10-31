<x-mail::message>
# Order Confirmed! 🎉

Thank you for your purchase, **{{ $order->user?->name ?? 'Adventurer' }}**!

Your order has been confirmed and your items will be delivered to **{{ $order->ign }}** in-game.

<x-mail::panel>
**Order #{{ $order->id }}**

**Character:** {{ $order->ign }}
**Total:** ${{ number_format($order->total_cents / 100, 2) }}
**Date:** {{ $order->created_at->format('F j, Y \a\t g:i A') }}
**Status:** {{ ucfirst($order->status) }}
</x-mail::panel>

## Items Purchased

@foreach($order->items as $item)
- **{{ $item['name'] }}** x{{ $item['qty'] }} - ${{ number_format($item['price'] / 100, 2) }}
@endforeach

---

## How to Receive Your Items

@if($order->status === 'completed')
✅ **Your items are ready!**

Log into the game with character **{{ $order->ign }}** and your items will be automatically delivered to your inventory or bank.

If you don't receive your items within 5 minutes:
1. Make sure you're logged in with the correct character
2. Check your bank for any items that didn't fit in inventory
3. Try logging out and back in
4. Contact support if issues persist
@else
⏳ **Processing your order...**

Your payment is being processed. Once completed, your items will be delivered automatically when you log in with character **{{ $order->ign }}**.

You'll receive another email when your items are ready!
@endif

<x-mail::button :url="url('/dashboard')">
View Order Status
</x-mail::button>

---

## Need Help?

If you have any questions or issues with your order:

- Check your [Dashboard]({{ url('/dashboard') }}) for order status
- Make sure your character is linked to your account
- Contact support via Discord or email

---

Thank you for supporting Elvarg Rebirth!

Best regards,<br>
{{ config('app.name') }} Team
</x-mail::message>
