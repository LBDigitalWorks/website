# Email Customization Guide

Complete guide to customizing your Elvarg email templates with beautiful HTML styling.

## Email Templates Location

I've already published the email templates to:
```
resources/views/vendor/mail/
├── html/
│   ├── themes/
│   │   └── default.css          ← Main styles
│   ├── header.blade.php          ← Logo/header section
│   ├── footer.blade.php          ← Footer section
│   ├── message.blade.php         ← Email wrapper
│   ├── button.blade.php          ← Button component
│   ├── panel.blade.php           ← Panel component
│   └── ...
└── text/                         ← Plain text versions
```

---

## Quick Customization: Brand Colors & Logo

### Step 1: Customize Colors

Edit `resources/views/vendor/mail/html/themes/default.css`:

**Find and replace these colors:**

```css
/* Original Laravel colors */
.button-primary {
    background-color: #2d3748;  /* Change to Elvarg purple */
}

a {
    color: #3869d4;  /* Change to your brand color */
}
```

**Replace with Elvarg colors:**

```css
/* Elvarg brand colors */
.button-primary {
    background-color: #9b5cff;  /* Elvarg purple */
}

a {
    color: #9b5cff;  /* Elvarg purple */
}

/* Add gradient background */
.wrapper {
    background: linear-gradient(135deg, #0a0118 0%, #1a0f2e 100%);
}

/* Make inner content card stand out */
.inner-body {
    background-color: #1e1333;
    border: 1px solid #2d1b4e;
}

/* Update heading colors */
h1 {
    color: #ffffff;
}

/* Update text colors for dark theme */
body {
    color: #b8b4c7;
}

p {
    color: #b8b4c7;
}
```

### Step 2: Add Your Logo

Edit `resources/views/vendor/mail/html/header.blade.php`:

**Replace:**
```blade
@if (trim($slot) === 'Laravel')
<img src="https://laravel.com/img/notification-logo.png" class="logo" alt="Laravel Logo">
@else
{!! $slot !!}
@endif
```

**With:**
```blade
<img src="{{ asset('images/logo.png') }}" class="logo" alt="Elvarg" style="height: 50px;">
```

Or use a hosted logo URL:
```blade
<img src="https://yourdomain.com/images/logo.png" class="logo" alt="Elvarg" style="height: 50px;">
```

### Step 3: Update Footer

Edit `resources/views/vendor/mail/html/footer.blade.php` or `message.blade.php` (line 24):

```blade
© {{ date('Y') }} Elvarg Reborn. All rights reserved.
<br>
<a href="{{ url('/') }}">Visit Website</a> |
<a href="{{ url('/downloads') }}">Download Client</a>
```

---

## Complete Custom Email Theme (Elvarg Style)

### Create Custom Theme File

Create: `resources/views/vendor/mail/html/themes/elvarg.css`

```css
/* Elvarg Email Theme */

/* Base */
body,
body *:not(html):not(style):not(br):not(tr):not(code) {
    box-sizing: border-box;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

body {
    -webkit-text-size-adjust: none;
    background: linear-gradient(135deg, #0a0118 0%, #1a0f2e 100%);
    color: #b8b4c7;
    line-height: 1.6;
    margin: 0;
    padding: 0;
    width: 100% !important;
}

/* Links */
a {
    color: #9b5cff;
    text-decoration: none;
}

a:hover {
    color: #b87fff;
}

/* Typography */
h1 {
    color: #ffffff;
    font-family: 'Cinzel', serif;
    font-size: 24px;
    font-weight: 700;
    margin-top: 0;
    text-align: center;
}

h2 {
    color: #e8e5f0;
    font-size: 20px;
    font-weight: 600;
    margin-top: 0;
}

h3 {
    color: #e8e5f0;
    font-size: 18px;
    font-weight: 600;
    margin-top: 0;
}

p {
    color: #b8b4c7;
    font-size: 16px;
    line-height: 1.6;
    margin-top: 0;
}

/* Layout */
.wrapper {
    -premailer-width: 100%;
    background: linear-gradient(135deg, #0a0118 0%, #1a0f2e 100%);
    margin: 0;
    padding: 40px 0;
    width: 100%;
}

.content {
    -premailer-width: 100%;
    margin: 0 auto;
    padding: 0;
    width: 100%;
}

/* Header */
.header {
    padding: 30px 0;
    text-align: center;
    background: rgba(155, 92, 255, 0.1);
    border-bottom: 2px solid #9b5cff;
}

.header a {
    display: inline-block;
    font-size: 24px;
    font-weight: 700;
    text-decoration: none;
    color: #ffffff;
    font-family: 'Cinzel', serif;
}

.logo {
    height: 50px;
    width: auto;
}

/* Body */
.body {
    -premailer-width: 100%;
    background: linear-gradient(135deg, #0a0118 0%, #1a0f2e 100%);
    margin: 0;
    padding: 0;
    width: 100%;
}

.inner-body {
    -premailer-width: 570px;
    background-color: #1e1333;
    border: 1px solid #2d1b4e;
    border-radius: 12px;
    margin: 30px auto;
    padding: 40px;
    width: 570px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
}

/* Buttons */
.button {
    -premailer-width: 100%;
    border-radius: 8px;
    margin: 30px auto;
    padding: 0;
    text-align: center;
    width: 100%;
}

.button a {
    -premailer-width: 100%;
    border-radius: 8px;
    color: #ffffff;
    display: inline-block;
    font-size: 16px;
    font-weight: 600;
    padding: 14px 40px;
    text-decoration: none;
    text-align: center;
    background: linear-gradient(135deg, #9b5cff 0%, #b87fff 100%);
    box-shadow: 0 4px 15px rgba(155, 92, 255, 0.4);
    transition: all 0.3s ease;
}

.button-primary a {
    background: linear-gradient(135deg, #9b5cff 0%, #b87fff 100%);
}

.button-success a {
    background-color: #48bb78;
}

.button-error a {
    background-color: #e53e3e;
}

/* Panel */
.panel {
    background-color: rgba(155, 92, 255, 0.1);
    border: 1px solid #9b5cff;
    border-radius: 8px;
    margin: 20px 0;
    padding: 20px;
}

.panel-content {
    color: #e8e5f0;
}

/* Subcopy */
.subcopy {
    border-top: 1px solid #2d1b4e;
    margin-top: 30px;
    padding-top: 30px;
}

.subcopy p {
    color: #8b7fa8;
    font-size: 14px;
    line-height: 1.5;
}

/* Footer */
.footer {
    -premailer-width: 570px;
    margin: 0 auto;
    padding: 30px 0;
    text-align: center;
    width: 570px;
}

.footer p {
    color: #8b7fa8;
    font-size: 14px;
    text-align: center;
}

.footer a {
    color: #9b5cff;
    text-decoration: underline;
}

/* Table */
.table table {
    -premailer-width: 100%;
    margin: 30px auto;
    width: 100%;
}

.table th {
    background-color: rgba(155, 92, 255, 0.2);
    border-bottom: 1px solid #9b5cff;
    padding: 12px;
    text-align: left;
    color: #ffffff;
}

.table td {
    border-bottom: 1px solid #2d1b4e;
    color: #b8b4c7;
    padding: 12px;
}

/* Responsive */
@media only screen and (max-width: 600px) {
    .inner-body {
        width: 100% !important;
        padding: 20px !important;
    }

    .footer {
        width: 100% !important;
    }
}

/* Promotions (optional highlight boxes) */
.promotion {
    background: linear-gradient(135deg, rgba(155, 92, 255, 0.2), rgba(184, 127, 255, 0.1));
    border: 2px solid #9b5cff;
    border-radius: 12px;
    margin: 30px 0;
    padding: 25px;
    text-align: center;
}

.promotion h2 {
    color: #ffffff;
    margin-bottom: 15px;
}
```

### Update Config to Use Custom Theme

Edit `config/mail.php` (add this at the bottom):

```php
'markdown' => [
    'theme' => 'elvarg',  // Use 'elvarg' instead of 'default'
    'paths' => [
        resource_path('views/vendor/mail'),
    ],
],
```

---

## Customize Individual Email Templates

### Create Custom Notification Classes

#### Email Verification Email

Create `app/Notifications/CustomVerifyEmail.php`:

```php
<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class CustomVerifyEmail extends BaseVerifyEmail
{
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verify Your Elvarg Account')
            ->greeting('Welcome to Elvarg, ' . $notifiable->name . '!')
            ->line('Thank you for joining Elvarg Reborn! We\'re excited to have you.')
            ->line('Before you can start your adventure, please verify your email address by clicking the button below:')
            ->action('Verify Email Address', $verificationUrl)
            ->line('This verification link will expire in **60 minutes**.')
            ->line('---')
            ->line('Once verified, you can:')
            ->line('• Download the game client')
            ->line('• Link your in-game characters')
            ->line('• Claim vote rewards and donations')
            ->line('---')
            ->line('If you did not create an account, please ignore this email.')
            ->salutation('See you in-game!');
    }
}
```

#### Password Reset Email

Create `app/Notifications/CustomResetPassword.php`:

```php
<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class CustomResetPassword extends BaseResetPassword
{
    public function toMail($notifiable)
    {
        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ], false));

        return (new MailMessage)
            ->subject('Reset Your Elvarg Password')
            ->greeting('Hello, ' . $notifiable->name . '!')
            ->line('You are receiving this email because we received a password reset request for your Elvarg account.')
            ->line('Click the button below to reset your password:')
            ->action('Reset Password', $resetUrl)
            ->line('This password reset link will expire in **60 minutes**.')
            ->line('---')
            ->line('**Security Tips:**')
            ->line('• Never share your password with anyone')
            ->line('• Use a unique password for your Elvarg account')
            ->line('• Enable email verification for added security')
            ->line('---')
            ->line('If you did not request a password reset, no further action is required. Your password will remain unchanged.')
            ->salutation('Stay safe!');
    }
}
```

### Register Custom Notifications in User Model

Edit `app/Models/User.php`:

```php
use App\Notifications\CustomVerifyEmail;
use App\Notifications\CustomResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    // ... existing code ...

    /**
     * Send email verification notification
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new CustomVerifyEmail);
    }

    /**
     * Send password reset notification
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPassword($token));
    }
}
```

---

## Advanced Customizations

### Add Images/Banner to Emails

Edit `resources/views/vendor/mail/html/message.blade.php`:

After the header, add:

```blade
{{-- Header --}}
<x-slot:header>
<x-mail::header :url="config('app.url')">
{{ config('app.name') }}
</x-mail::header>
</x-slot:header>

{{-- Banner Image (new) --}}
<tr>
    <td style="padding: 0;">
        <img src="{{ asset('images/email-banner.png') }}"
             alt="Elvarg"
             style="width: 100%; max-width: 600px; display: block; margin: 0 auto;">
    </td>
</tr>

{{-- Body --}}
{!! $slot !!}
```

### Add Social Media Links to Footer

Edit `resources/views/vendor/mail/html/footer.blade.php`:

```blade
<tr>
<td>
<p class="f-fallback sub align-center">
    © {{ date('Y') }} Elvarg Reborn. All rights reserved.
    <br>
    <a href="{{ url('/') }}">Visit Website</a> |
    <a href="{{ url('/downloads') }}">Download</a> |
    <a href="{{ url('/vote') }}">Vote</a>
    <br><br>
    Follow us:
    <a href="https://discord.gg/yourserver">Discord</a> |
    <a href="https://twitter.com/yourhandle">Twitter</a>
</p>
</td>
</tr>
```

### Create Welcome Email

Create `app/Mail/WelcomeEmail.php`:

```php
<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to Elvarg Reborn!',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.welcome',
        );
    }
}
```

Create template `resources/views/emails/welcome.blade.php`:

```blade
<x-mail::message>
# Welcome to Elvarg, {{ $user->name }}!

Your account has been successfully verified. You're now ready to start your adventure!

## Getting Started

<x-mail::button :url="url('/downloads')">
Download Client
</x-mail::button>

### Here's what you can do now:

- **Link Your Character** - Connect your in-game account to the website
- **Vote for Rewards** - Get free items by voting for us
- **Visit the Store** - Support the server and get exclusive items
- **Join Discord** - Connect with the community

<x-mail::panel>
**Pro Tip:** Link your in-game character on your dashboard to claim donations and vote rewards automatically!
</x-mail::panel>

Thanks for joining us!

{{ config('app.name') }} Team
</x-mail::message>
```

Send after email verification in your controller.

---

## Testing Your Email Design

### Method 1: Preview in Browser

Create a test route in `routes/web.php`:

```php
Route::get('/email-preview', function () {
    $user = App\Models\User::first();

    return (new App\Notifications\CustomVerifyEmail)
        ->toMail($user);
});
```

Visit: `http://localhost:8000/email-preview`

### Method 2: Send Test Email

```bash
php artisan tinker
```

```php
$user = User::first();
$user->sendEmailVerificationNotification();
// or
$user->sendPasswordResetNotification('test-token');
```

### Method 3: Mailtrap (Recommended)

Use [Mailtrap.io](https://mailtrap.io) to preview emails:

1. Sign up for free account
2. Get SMTP credentials
3. Update `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
```

All emails will be caught in Mailtrap's inbox where you can preview them.

---

## Color Palette Reference

Use these Elvarg brand colors in your customizations:

```css
/* Primary Brand Colors */
--brand-purple: #9b5cff;
--brand-purple-light: #b87fff;
--brand-purple-dark: #7a3fd9;

/* Background Colors */
--bg-primary: #0a0118;
--bg-secondary: #1a0f2e;
--bg-panel: #1e1333;
--bg-panel-hover: #2d1b4e;

/* Text Colors */
--text-primary: #ffffff;
--text-secondary: #e8e5f0;
--text-muted: #b8b4c7;
--text-subtle: #8b7fa8;

/* Border Colors */
--border-primary: #2d1b4e;
--border-accent: #9b5cff;

/* Status Colors */
--success: #4caf50;
--warning: #ff9800;
--error: #f44336;
--info: #2196f3;
```

---

## Summary

✅ **Published email templates** to `resources/views/vendor/mail/`
✅ **Created custom Elvarg theme** with dark colors and gradients
✅ **Customized header** with logo support
✅ **Enhanced footer** with links
✅ **Custom notification classes** for verification and password reset
✅ **Added testing methods** to preview emails

### Quick Customization Checklist:

1. ✅ Edit `default.css` or create `elvarg.css` theme
2. ✅ Update `header.blade.php` with your logo
3. ✅ Modify `footer.blade.php` with your links
4. ✅ Create custom notification classes
5. ✅ Test with Mailtrap or preview route
6. ✅ Deploy to production

Your emails will now match your Elvarg brand! 🎨
