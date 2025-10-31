# Email Setup Guide for Elvarg Website

This guide explains how to configure email sending for user registration, password resets, and email verification.

## Current Status

Your Laravel application already has email functionality built-in:
- ✅ **Email Verification** - Users verify their email after registration
- ✅ **Password Reset** - Users can request password reset links
- ✅ **Welcome Emails** - (Can be added)

Currently, emails are set to `log` mode (`.env` line 51), which means they're written to `storage/logs/laravel.log` instead of being sent.

---

## Email Service Options

You have several options for sending emails:

### **Option 1: SMTP (Recommended for Most Cases)**

Use your web hosting provider's SMTP server or a third-party service.

**Popular SMTP Services:**
- **Gmail** - Free, 500 emails/day limit
- **Outlook/Office 365** - Free for personal, paid for business
- **Hostinger/Plesk Mail** - Usually included with hosting
- **Custom Domain Email** - If you have email@elvarg.io

### **Option 2: Transactional Email Services (Best for High Volume)**

Professional services designed for sending application emails:

| Service | Free Tier | Price | Best For |
|---------|-----------|-------|----------|
| **Resend** | 3,000/month | $20/month for 50k | Modern API, easy setup |
| **Mailgun** | 5,000/month | $35/month for 50k | Popular, reliable |
| **SendGrid** | 100/day | $15/month for 50k | Large scale |
| **Amazon SES** | 62,000/month | $0.10 per 1,000 | AWS users |
| **Postmark** | 100/month | $15/month for 10k | High deliverability |

### **Option 3: Plesk Mail Server (If Using Plesk Hosting)**

If your hosting uses Plesk, you can send through your server's mail system.

---

## Setup Instructions

### **Option 1: Gmail SMTP (Quick Setup for Testing)**

#### Step 1: Enable App Passwords in Gmail

1. Go to [Google Account Settings](https://myaccount.google.com/security)
2. Enable **2-Step Verification** (required)
3. Go to [App Passwords](https://myaccount.google.com/apppasswords)
4. Select "Mail" and "Other" (name it "Elvarg Website")
5. Copy the 16-character password generated

#### Step 2: Update `.env` File

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password-here
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

#### Step 3: Test

```bash
php artisan tinker
```

Then run:
```php
Mail::raw('Test email from Elvarg', function($message) {
    $message->to('your-test-email@gmail.com')->subject('Test');
});
```

Check your inbox!

---

### **Option 2: Resend (Modern, Developer-Friendly)**

Resend is a modern email API with a generous free tier and excellent deliverability.

#### Step 1: Sign Up

1. Go to [resend.com](https://resend.com)
2. Sign up for free account
3. Verify your domain (or use their testing domain)

#### Step 2: Get API Key

1. Go to **API Keys** section
2. Create a new API key
3. Copy the key (starts with `re_`)

#### Step 3: Install Resend Package

```bash
composer require resend/resend-laravel
```

#### Step 4: Update `.env`

```env
MAIL_MAILER=resend
RESEND_API_KEY=re_your_api_key_here
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

#### Step 5: Publish Config (Optional)

```bash
php artisan vendor:publish --tag=resend-config
```

---

### **Option 3: Mailgun**

Popular choice, reliable and well-integrated with Laravel.

#### Step 1: Sign Up

1. Go to [mailgun.com](https://www.mailgun.com)
2. Sign up and verify your email
3. Add and verify your domain

#### Step 2: Get Credentials

1. Go to **Sending > Domain Settings**
2. Copy your **Domain** and **API Key**

#### Step 3: Install Mailgun Package

```bash
composer require symfony/mailgun-mailer symfony/http-client
```

#### Step 4: Update `.env`

```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=mg.yourdomain.com
MAILGUN_SECRET=your-mailgun-api-key
MAILGUN_ENDPOINT=api.mailgun.net
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

---

### **Option 4: SendGrid**

#### Step 1: Sign Up & Get API Key

1. Go to [sendgrid.com](https://sendgrid.com)
2. Sign up for free account
3. Create an API key in **Settings > API Keys**

#### Step 2: Configure SMTP Settings

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your-sendgrid-api-key
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

---

### **Option 5: Amazon SES**

Best for AWS users or high-volume senders.

#### Step 1: AWS Setup

1. Sign up for [AWS](https://aws.amazon.com)
2. Go to Amazon SES service
3. Verify your domain or email
4. Request production access (starts in sandbox mode)

#### Step 2: Get Credentials

1. Go to **IAM** > **Users** > **Create User**
2. Give user SES permissions
3. Create access key and secret

#### Step 3: Install Package

```bash
composer require aws/aws-sdk-php
```

#### Step 4: Update `.env`

```env
MAIL_MAILER=ses
AWS_ACCESS_KEY_ID=your-access-key
AWS_SECRET_ACCESS_KEY=your-secret-key
AWS_DEFAULT_REGION=us-east-1
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

---

### **Option 6: Plesk Mail Server (Hosting Provider)**

If your hosting has Plesk with mail server configured:

#### Step 1: Create Email Account in Plesk

1. Log into Plesk
2. Go to **Mail** > **Email Addresses**
3. Create `noreply@yourdomain.com`
4. Set a strong password

#### Step 2: Get SMTP Settings from Plesk

Usually:
- Host: `mail.yourdomain.com` or your server IP
- Port: `587` (TLS) or `465` (SSL)
- Username: `noreply@yourdomain.com`
- Password: The password you set

#### Step 3: Update `.env`

```env
MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=587
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

---

## Testing Email Configuration

### Method 1: Laravel Tinker (Quick Test)

```bash
php artisan tinker
```

```php
Mail::raw('This is a test email from Elvarg!', function($message) {
    $message->to('your-email@gmail.com')
            ->subject('Test Email');
});
```

### Method 2: Test Registration Flow

1. Go to your website's registration page
2. Register with a real email address
3. Check your inbox for verification email
4. Click the verification link

### Method 3: Test Password Reset

1. Go to "Forgot Password" page
2. Enter your email
3. Check inbox for reset link
4. Click link and reset password

### Method 4: Check Logs

If emails fail, check:

```bash
tail -f storage/logs/laravel.log
```

Look for email-related errors.

---

## Customizing Email Templates

Laravel uses Blade templates for emails. You can customize them:

### Publish Email Templates

```bash
php artisan vendor:publish --tag=laravel-mail
```

Templates will be in `resources/views/vendor/mail/`

### Customize Verification Email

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
            ->greeting('Welcome to Elvarg!')
            ->line('Thanks for registering! Please verify your email to get started.')
            ->action('Verify Email Address', $verificationUrl)
            ->line('This link will expire in 60 minutes.')
            ->line('If you did not create an account, no further action is required.');
    }
}
```

Update `app/Models/User.php`:

```php
use App\Notifications\CustomVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    // ...

    public function sendEmailVerificationNotification()
    {
        $this->notify(new CustomVerifyEmail);
    }
}
```

### Customize Password Reset Email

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
        return (new MailMessage)
            ->subject('Reset Your Elvarg Password')
            ->greeting('Hello!')
            ->line('You are receiving this email because we received a password reset request for your account.')
            ->action('Reset Password', url(route('password.reset', ['token' => $this->token, 'email' => $notifiable->email], false)))
            ->line('This password reset link will expire in 60 minutes.')
            ->line('If you did not request a password reset, no further action is required.');
    }
}
```

Update `app/Models/User.php`:

```php
use App\Notifications\CustomResetPassword;

class User extends Authenticatable
{
    // ...

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPassword($token));
    }
}
```

---

## Email Branding

### Add Logo to Emails

```bash
php artisan vendor:publish --tag=laravel-mail
```

Edit `resources/views/vendor/mail/html/header.blade.php`:

```blade
<a href="{{ $url }}" style="display: inline-block;">
    <img src="{{ asset('images/logo.png') }}" alt="Elvarg" height="50">
</a>
```

### Customize Colors

Edit `config/mail.php`, add:

```php
'markdown' => [
    'theme' => 'default',
    'paths' => [
        resource_path('views/vendor/mail'),
    ],
],
```

Then customize `resources/views/vendor/mail/html/themes/default.css`

---

## Production Considerations

### 1. **Use Queue for Emails (Important!)**

Sending emails synchronously can slow down your app. Use queues:

#### Update `.env`:
```env
QUEUE_CONNECTION=database
```

#### Run Queue Worker:
```bash
php artisan queue:work
```

Or add to supervisor/systemd to keep running:

```ini
[program:elvarg-queue]
command=php /path/to/elvarg-new/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
```

### 2. **Email Deliverability Tips**

- ✅ **Verify your domain** with your email provider
- ✅ **Set up SPF record** in DNS
- ✅ **Set up DKIM** in DNS
- ✅ **Set up DMARC** policy
- ✅ **Use a real "from" address** (not noreply@localhost)
- ✅ **Include unsubscribe links** for marketing emails
- ✅ **Monitor bounce rates**

### 3. **SPF Record Example**

Add this TXT record to your DNS:

```
v=spf1 include:_spf.google.com ~all
```

(Replace with your provider's SPF record)

### 4. **Rate Limiting**

Most free email services have rate limits:
- Gmail: 500/day
- SendGrid Free: 100/day
- Resend Free: 3,000/month

Monitor your usage!

---

## Troubleshooting

### Emails Not Sending

**Check 1**: Verify `.env` settings
```bash
php artisan config:clear
php artisan cache:clear
```

**Check 2**: Test mail configuration
```bash
php artisan tinker
Mail::raw('Test', fn($m) => $m->to('test@example.com')->subject('Test'));
```

**Check 3**: Check logs
```bash
tail -f storage/logs/laravel.log
```

### Common Errors

**"Connection refused"**
- Wrong MAIL_HOST or MAIL_PORT
- Firewall blocking SMTP

**"Authentication failed"**
- Wrong MAIL_USERNAME or MAIL_PASSWORD
- Need to enable "less secure apps" (Gmail)
- Need to generate app password (Gmail with 2FA)

**"Must verify email first"**
- Update User model: `implements MustVerifyEmail`
- Routes already protected with `verified` middleware

---

## Recommended Setup

### For Development/Testing:
```env
MAIL_MAILER=log
```
Emails logged to `storage/logs/laravel.log`

### For Production (Small Server):
```env
MAIL_MAILER=smtp
# Use Gmail, Outlook, or hosting SMTP
```

### For Production (Growing Server):
```env
MAIL_MAILER=resend
# or mailgun, sendgrid
```

### For Production (Large Scale):
```env
MAIL_MAILER=ses
# AWS SES with queue system
```

---

## Quick Start Recommendations

**Just want to test?**
→ Use Gmail SMTP (5 minutes to setup)

**Want professional emails?**
→ Use Resend (free tier, modern API)

**Already using AWS?**
→ Use Amazon SES (cheapest at scale)

**Need maximum deliverability?**
→ Use Postmark or SendGrid

**Using Plesk hosting?**
→ Use Plesk mail server (already included)

---

## Summary

1. Choose an email service provider
2. Update `.env` with SMTP/API credentials
3. Clear config cache: `php artisan config:clear`
4. Test with tinker or registration flow
5. Optionally customize email templates
6. Set up queue workers for production
7. Configure DNS records (SPF, DKIM) for better deliverability

Your authentication system already supports:
- ✅ Email verification after registration
- ✅ Password reset emails
- ✅ All email templates ready to go

Just configure the mail settings and you're ready! 📧
