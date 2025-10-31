# Custom Email Templates - Usage Guide

All custom email templates have been created and are ready to use!

## What's Been Created

### ✅ Notification Classes (Auto-sent by Laravel)

1. **CustomVerifyEmail** (`app/Notifications/CustomVerifyEmail.php`)
   - Sent automatically when user registers
   - Beautiful welcome message with checkmarks
   - Lists all features they can use
   - Expires in 60 minutes

2. **CustomResetPassword** (`app/Notifications/CustomResetPassword.php`)
   - Sent automatically when user requests password reset
   - Security tips included
   - Clear call-to-action button
   - Expires in 60 minutes

### ✅ Mailable Classes (Manual sending)

3. **WelcomeMail** (`app/Mail/WelcomeMail.php`)
   - Send after email verification completes
   - Complete onboarding guide
   - Quick links to all features
   - Template: `resources/views/emails/welcome.blade.php`

4. **OrderConfirmationMail** (`app/Mail/OrderConfirmationMail.php`)
   - Send after Stripe payment completes
   - Shows order details and items
   - Instructions for claiming items
   - Template: `resources/views/emails/order-confirmation.blade.php`

5. **VoteRewardMail** (`app/Mail/VoteRewardMail.php`)
   - Send when vote rewards are ready
   - Shows vote count and rewards
   - Instructions for claiming
   - Template: `resources/views/emails/vote-reward.blade.php`

---

## How to Use

### Email Verification & Password Reset (Automatic)

These work automatically! Just register or reset password:

1. User registers → `CustomVerifyEmail` sent automatically
2. User clicks "Forgot Password" → `CustomResetPassword` sent automatically

**Note:** Email verification is now ENABLED in your User model (`implements MustVerifyEmail`)

---

### Welcome Email (After Verification)

Send this after a user verifies their email:

#### Option 1: In Email Verification Controller

Edit `app/Http/Controllers/Auth/VerifiedEmailResponse.php` or add to your verification listener:

```php
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;

// After email is verified
Mail::to($user->email)->send(new WelcomeMail($user));
```

#### Option 2: Listen for Verified Event

Create a listener in `app/Listeners/SendWelcomeEmail.php`:

```php
<?php

namespace App\Listeners;

use App\Mail\WelcomeMail;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmail
{
    public function handle(Verified $event)
    {
        Mail::to($event->user->email)->send(new WelcomeMail($event->user));
    }
}
```

Register in `app/Providers/EventServiceProvider.php`:

```php
protected $listen = [
    \Illuminate\Auth\Events\Verified::class => [
        \App\Listeners\SendWelcomeEmail::class,
    ],
];
```

---

### Order Confirmation Email

Send after Stripe payment is successful:

#### In Your Stripe Webhook Handler

Edit `app/Http/Controllers/StripeWebhookController.php`:

```php
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Mail;

public function handleWebhook(Request $request)
{
    // ... your existing webhook code ...

    if ($event->type === 'checkout.session.completed') {
        // ... create order ...

        // Send confirmation email
        if ($order->user && $order->user->email) {
            Mail::to($order->user->email)->send(new OrderConfirmationMail($order));
        }
    }
}
```

**Or send immediately after order creation:**

```php
// After order is created and payment confirmed
$order = Order::create([...]);

Mail::to($user->email)->send(new OrderConfirmationMail($order));
```

---

### Vote Reward Email

Send when votes are ready to claim:

#### In Your Vote System

When a user votes successfully:

```php
use App\Mail\VoteRewardMail;
use Illuminate\Support\Facades\Mail;

// After vote is recorded
$username = 'PlayerName';
$voteCount = 5; // Total unclaimed votes
$rewardAmount = 5; // Vote tickets to give

// Send notification email
Mail::to($user->email)->send(
    new VoteRewardMail($username, $voteCount, $rewardAmount)
);
```

**Or in your Vote Controller:**

```php
public function callback(Request $request)
{
    // ... record vote ...

    $vote = Vote::create([...]);

    // Get total pending votes
    $pendingVotes = Vote::where('username', $username)
        ->where('claimed', false)
        ->count();

    // Send email
    if ($user = User::where('email', $username)->first()) {
        Mail::to($user->email)->send(
            new VoteRewardMail($username, $pendingVotes, $pendingVotes)
        );
    }
}
```

---

## Email Content Overview

### 1. Email Verification (`CustomVerifyEmail`)

**Subject:** Verify Your Elvarg Account

**Content:**
- Welcome greeting with player name
- Call to action button
- List of features they can access
- Expiration notice (60 minutes)

### 2. Password Reset (`CustomResetPassword`)

**Subject:** Reset Your Elvarg Password

**Content:**
- Greeting with name
- Reset password button
- Security tips with emojis
- Expiration notice (60 minutes)

### 3. Welcome Email (`WelcomeMail`)

**Subject:** Welcome to Elvarg Rebirth!

**Content:**
- Congratulations message
- Download client button
- Getting started checklist
- Quick links to all features
- Pro tips for new players

### 4. Order Confirmation (`OrderConfirmationMail`)

**Subject:** Order Confirmation - Elvarg Store

**Content:**
- Order number and details
- List of items purchased
- Total amount paid
- Delivery instructions
- How to contact support

### 5. Vote Reward (`VoteRewardMail`)

**Subject:** Your Vote Rewards are Ready!

**Content:**
- Thank you message
- Vote count and reward amount
- Claim instructions (::claimvotes)
- Benefits of voting
- Encouragement to vote again

---

## Testing Your Emails

### Method 1: Tinker (Quick Test)

```bash
php artisan tinker
```

```php
// Test verification email
$user = User::first();
$user->sendEmailVerificationNotification();

// Test password reset
$user->sendPasswordResetNotification('test-token');

// Test welcome email
Mail::to('test@example.com')->send(new App\Mail\WelcomeMail($user));

// Test order confirmation
$order = Order::first();
Mail::to('test@example.com')->send(new App\Mail\OrderConfirmationMail($order));

// Test vote reward
Mail::to('test@example.com')->send(new App\Mail\VoteRewardMail('TestPlayer', 5, 5));
```

### Method 2: Create Test Route

Add to `routes/web.php`:

```php
Route::get('/test-emails', function() {
    $user = User::first();
    $order = Order::first();

    return view('test-emails', [
        'verify' => (new App\Notifications\CustomVerifyEmail)->toMail($user),
        'reset' => (new App\Notifications\CustomResetPassword('test-token'))->toMail($user),
        'welcome' => new App\Mail\WelcomeMail($user),
        'order' => new App\Mail\OrderConfirmationMail($order),
        'vote' => new App\Mail\VoteRewardMail('TestPlayer', 5, 5),
    ]);
})->middleware('auth');
```

### Method 3: Use Mailtrap

Update `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
```

All emails will be caught in Mailtrap for preview!

---

## Queue Emails for Better Performance

### Update `.env`:

```env
QUEUE_CONNECTION=database
```

### Run Migrations:

```bash
php artisan queue:table
php artisan migrate
```

### Queue Emails Instead of Sending Immediately:

```php
// Instead of
Mail::to($user->email)->send(new WelcomeMail($user));

// Use queue
Mail::to($user->email)->queue(new WelcomeMail($user));
```

### Run Queue Worker:

```bash
php artisan queue:work
```

---

## Customization Tips

### Change Email Colors

Edit `.env`:

```env
MAIL_THEME=elvarg
```

### Edit Email Content

Edit templates in `resources/views/emails/`:
- `welcome.blade.php`
- `order-confirmation.blade.php`
- `vote-reward.blade.php`

### Add More Emails

```bash
php artisan make:mail CharacterVerifiedMail
```

Then create template and send where needed!

---

## Email Checklist

- ✅ Custom verification email with Elvarg branding
- ✅ Custom password reset with security tips
- ✅ Welcome email with onboarding guide
- ✅ Order confirmation with delivery instructions
- ✅ Vote reward notification
- ✅ All using Elvarg theme (dark purple)
- ✅ Responsive design for mobile
- ✅ User model configured to use custom emails

---

## Quick Reference

### Automatic Emails (No code needed):
- **Email Verification** - Sent on registration
- **Password Reset** - Sent on forgot password

### Manual Emails (Add code to send):
- **Welcome Email** - After verification
- **Order Confirmation** - After purchase
- **Vote Reward** - After voting

### Configuration:
- **Theme**: Set `MAIL_THEME=elvarg` in `.env`
- **From Address**: Set `MAIL_FROM_ADDRESS` in `.env`
- **Queues**: Set `QUEUE_CONNECTION=database` for performance

---

## Summary

✅ All 5 custom email templates created
✅ User model updated to use custom notifications
✅ Emails use Elvarg dark theme automatically
✅ Ready to send - just add the Mail::to() calls where needed
✅ Queue support for better performance

Your emails are ready! Configure your mail settings (see `EMAIL-SETUP-GUIDE.md`) and start sending beautiful branded emails! 📧✨
