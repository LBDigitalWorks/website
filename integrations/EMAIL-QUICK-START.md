# Email Quick Start Guide

## Current Status

✅ **Email infrastructure is already in place** (Laravel Breeze)
⚠️ **Email verification is optional** (currently disabled)
✅ **Password reset emails work** (ready to use once mail is configured)

---

## Option 1: Enable Email Verification (Recommended)

If you want users to verify their email addresses before accessing the site:

### Step 1: Enable in User Model

Edit `app/Models/User.php` line 5-11:

**Change from:**
```php
// use Illuminate\Contracts\Auth\MustVerifyEmail;
...
class User extends Authenticatable
```

**Change to:**
```php
use Illuminate\Contracts\Auth\MustVerifyEmail;
...
class User extends Authenticatable implements MustVerifyEmail
```

### Step 2: Routes Already Protected

Your `web.php` already uses the `verified` middleware:
```php
Route::get('/dashboard', [...])
    ->middleware(['auth', 'verified'])  // ← Already there!
```

This means users MUST verify email before accessing dashboard.

### Step 3: Configure Email Service

Choose from `EMAIL-SETUP-GUIDE.md`:
- Gmail SMTP (easiest for testing)
- Resend (best for production)
- Your hosting's mail server

Example `.env` for Gmail:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@elvarg.io
MAIL_FROM_NAME="Elvarg Reborn"
```

### Step 4: Clear Config Cache

```bash
php artisan config:clear
```

### Step 5: Test

1. Register a new account
2. Check email for verification link
3. Click link to verify
4. Access dashboard

---

## Option 2: Skip Email Verification (Quick & Easy)

If you don't want to require email verification:

### Already Done!

Your current setup does NOT require email verification because:
- `User.php` doesn't implement `MustVerifyEmail` (line 11)
- Users can access dashboard immediately after registration

### Still Want Password Reset Emails?

Even without email verification, password reset emails will work once you configure mail settings.

---

## Password Reset (Already Working)

Password reset functionality is already built-in:

### How It Works

1. User clicks "Forgot Password" on login page
2. User enters their email
3. Email sent with reset link (token valid 60 minutes)
4. User clicks link and sets new password

### Routes Already Set Up

- `/forgot-password` - Request reset link
- `/reset-password/{token}` - Reset password form

See: `routes/auth.php:13-25`

### Configure Mail Service

Just update `.env` with your email settings (see `EMAIL-SETUP-GUIDE.md`)

---

## Quickest Way to Test (5 Minutes)

### Use Gmail SMTP:

1. **Get Gmail App Password**
   - Go to https://myaccount.google.com/apppasswords
   - Generate password for "Mail" → "Other"
   - Copy 16-character password

2. **Update `.env`**
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=youremail@gmail.com
   MAIL_PASSWORD=abcd efgh ijkl mnop
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS=youremail@gmail.com
   MAIL_FROM_NAME="Elvarg Reborn"
   ```

3. **Clear Cache**
   ```bash
   php artisan config:clear
   ```

4. **Test in Tinker**
   ```bash
   php artisan tinker
   ```
   ```php
   Mail::raw('Test email!', fn($m) => $m->to('test@gmail.com')->subject('Test'));
   ```

5. **Test Registration/Password Reset**
   - Register or use "Forgot Password"
   - Check your inbox!

---

## Production Setup (Recommended)

For production, use a transactional email service:

### Option A: Resend (Modern, Easy)

1. Sign up at https://resend.com (free 3,000/month)
2. Get API key
3. Update `.env`:
   ```env
   MAIL_MAILER=resend
   RESEND_API_KEY=re_your_key_here
   MAIL_FROM_ADDRESS=noreply@yourdomain.com
   MAIL_FROM_NAME="Elvarg Reborn"
   ```
4. Install package:
   ```bash
   composer require resend/resend-laravel
   ```

### Option B: Your Hosting Mail Server

If using Plesk/cPanel hosting:

1. Create email: `noreply@yourdomain.com` in Plesk
2. Update `.env`:
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=mail.yourdomain.com
   MAIL_PORT=587
   MAIL_USERNAME=noreply@yourdomain.com
   MAIL_PASSWORD=your-password
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS=noreply@yourdomain.com
   MAIL_FROM_NAME="Elvarg Reborn"
   ```

---

## What Emails Are Sent?

### If Email Verification Enabled:

1. **Welcome Email** - Sent on registration
   - Subject: "Verify Email Address"
   - Contains verification link
   - Expires in 60 minutes

### Always Available:

2. **Password Reset** - Sent when user forgets password
   - Subject: "Reset Password Notification"
   - Contains reset link
   - Expires in 60 minutes

### Future Additions (Optional):

3. **Order Confirmation** - When user purchases from store
4. **Vote Reward Notification** - When rewards are ready
5. **Welcome Email** - After email verification

---

## Testing Checklist

### Email Configuration Working?

```bash
php artisan tinker
```
```php
Mail::raw('Test', fn($m) => $m->to('your@email.com')->subject('Test'));
// Check your inbox
```

### Registration Flow?

1. ✅ Go to `/register`
2. ✅ Fill out form and submit
3. ✅ If verification enabled: Check email for link
4. ✅ Click link (or skip if disabled)
5. ✅ Access `/dashboard`

### Password Reset Flow?

1. ✅ Go to `/login`
2. ✅ Click "Forgot your password?"
3. ✅ Enter email address
4. ✅ Check email for reset link
5. ✅ Click link and set new password
6. ✅ Login with new password

---

## Common Questions

### Q: Do I need email verification?

**No, it's optional.** If you don't enable it (by implementing `MustVerifyEmail` in User model), users can register and login immediately without verifying their email.

### Q: Will password reset still work without email verification?

**Yes!** Password reset is independent of email verification. As long as you configure mail settings, password reset will work.

### Q: What if I don't configure mail settings at all?

Currently your mail driver is set to `log`, which means:
- Emails are written to `storage/logs/laravel.log`
- No actual emails are sent
- You can still test the app, but users won't receive emails

### Q: Can I use different email addresses for different types of emails?

**Yes!** You can customize in the Notification classes:
- `app/Notifications/CustomVerifyEmail.php`
- `app/Notifications/CustomResetPassword.php`

### Q: How much does email sending cost?

**Free options:**
- Gmail: 500 emails/day (free)
- Resend: 3,000 emails/month (free)
- Your hosting: Usually included

---

## Summary

### Minimal Setup (No Verification):
1. Keep `User.php` as-is (verification disabled)
2. Configure mail settings in `.env` for password resets
3. Done! Users can register and login immediately

### Full Setup (With Verification):
1. Edit `User.php`: add `implements MustVerifyEmail`
2. Configure mail settings in `.env`
3. Clear cache: `php artisan config:clear`
4. Done! Users must verify email before accessing site

### For Full Documentation:
See `EMAIL-SETUP-GUIDE.md` for:
- Detailed setup instructions for all email providers
- Custom email templates
- Production considerations
- Troubleshooting

**Most users should start with Gmail SMTP for testing, then switch to Resend or hosting mail server for production.**
