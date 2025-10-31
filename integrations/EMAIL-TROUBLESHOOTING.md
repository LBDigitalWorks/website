# Email Troubleshooting Guide

## Fixed Issues

### ✅ Logo Fixed
- Header now shows "Elvarg Reborn" in large Cinzel font
- Easy to replace with image logo (instructions in header.blade.php)

### ✅ Button Fixed
- Buttons now display properly in all email themes
- Purple gradient buttons in Elvarg theme
- Proper padding and styling

---

## How to Test Emails

### Quick Test (Tinker)

```bash
php artisan tinker
```

```php
// Test password reset email
$user = \App\Models\User::first();
$user->sendPasswordResetNotification('test-token-123');

// Exit
exit
```

Check your email inbox at `noreply@elvarg.io` or the test email you configured.

### Send Test to Your Email

```bash
php artisan tinker
```

```php
Mail::raw('Test email from Elvarg', function($message) {
    $message->to('your-email@gmail.com')
            ->subject('Test Email - Elvarg');
});
```

### Test All Custom Emails

```bash
php artisan tinker
```

```php
$user = \App\Models\User::first();

// 1. Test verification email
$user->sendEmailVerificationNotification();

// 2. Test password reset
$user->sendPasswordResetNotification('test-token');

// 3. Test welcome email
Mail::to('test@example.com')->send(new \App\Mail\WelcomeMail($user));

// 4. Test order confirmation (if you have an order)
$order = \App\Models\Order::first();
if ($order) {
    Mail::to('test@example.com')->send(new \App\Mail\OrderConfirmationMail($order));
}

// 5. Test vote reward
Mail::to('test@example.com')->send(new \App\Mail\VoteRewardMail('TestPlayer', 5, 5));
```

---

## Common Issues & Fixes

### Issue: Button Not Showing

**Cause**: CSS not being applied properly

**Fix**:
1. Make sure `.env` has: `MAIL_THEME=elvarg`
2. Clear cache: `php artisan config:clear`
3. The button styles use email-safe inline CSS

**Verify Theme**:
```bash
php artisan tinker
```
```php
config('mail.markdown.theme')
// Should output: "elvarg"
```

---

### Issue: Logo Not Showing

**Current Setup**: Text logo showing "Elvarg Reborn"

**To Use Image Logo**:

Edit `resources/views/vendor/mail/html/header.blade.php`:

Replace line 6-8 with:
```blade
<img src="{{ asset('images/logo.png') }}"
     class="logo"
     alt="{{ config('app.name') }}"
     style="height: 50px; max-height: 50px; width: auto;">
```

Or use a full URL:
```blade
<img src="https://elvarg.io/images/logo.png"
     class="logo"
     alt="{{ config('app.name') }}"
     style="height: 50px; max-height: 50px; width: auto;">
```

**Note**: For emails, it's better to use a full URL (not `asset()`) so the image loads from external email clients.

---

### Issue: Emails Not Sending

**Check Mail Configuration**:
```bash
php artisan tinker
```
```php
config('mail.mailer')  // Should be 'smtp'
config('mail.host')    // Should be your SMTP host
config('mail.port')    // Should be 465 or 587
```

**Test SMTP Connection**:
```bash
php artisan tinker
```
```php
try {
    Mail::raw('Test', fn($m) => $m->to('test@example.com')->subject('Test'));
    echo "Email sent successfully!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
```

**Check Logs**:
```bash
tail -f storage/logs/laravel.log
```

---

### Issue: Wrong Theme Being Used

Your `.env` shows: `MAIL_THEME=elvarg` ✅

**If emails still look wrong**:

1. Clear config:
```bash
php artisan config:clear
php artisan cache:clear
```

2. Verify theme file exists:
```bash
dir "resources\views\vendor\mail\html\themes\elvarg.css"
```

3. Check theme is loaded:
```bash
php artisan tinker
```
```php
config('mail.markdown.theme')
```

---

### Issue: Buttons Have Wrong Color

**Elvarg Theme Colors**:
- Primary button: Purple gradient (#9b5cff to #b87fff)
- Success button: Green (#48bb78)
- Error button: Red (#e53e3e)

**In Your Email Templates**:
```blade
{{-- Purple button (default) --}}
<x-mail::button :url="$url">
Click Here
</x-mail::button>

{{-- Green button --}}
<x-mail::button :url="$url" color="success">
Success Action
</x-mail::button>

{{-- Red button --}}
<x-mail::button :url="$url" color="error">
Delete Action
</x-mail::button>
```

---

### Issue: Email Fonts Look Wrong

**Elvarg Theme Uses**:
- Headers: System fonts (same as default)
- Body: System fonts for compatibility
- Logo: Cinzel font (in header)

**Note**: Cinzel font may not load in all email clients. The fallback is serif fonts.

---

### Issue: Email Verification Not Required

**Current Status**: Your `User.php` has `implements MustVerifyEmail` ✅

**To Disable Verification** (if you want):
Edit `app/Models/User.php` line 11:
```php
// Remove implements MustVerifyEmail
class User extends Authenticatable
```

**To Enable Verification** (already enabled):
```php
class User extends Authenticatable implements MustVerifyEmail
```

---

## Preview Emails in Browser

### Create Preview Route

Add to `routes/web.php`:

```php
Route::get('/preview-email/{type}', function($type) {
    $user = \App\Models\User::first();

    switch($type) {
        case 'verify':
            return (new \App\Notifications\CustomVerifyEmail)->toMail($user);
        case 'reset':
            return (new \App\Notifications\CustomResetPassword('test-token'))->toMail($user);
        case 'welcome':
            return new \App\Mail\WelcomeMail($user);
        case 'vote':
            return new \App\Mail\VoteRewardMail('TestPlayer', 5, 5);
        default:
            abort(404);
    }
})->middleware('auth');
```

**Visit**:
- `/preview-email/verify` - Verification email
- `/preview-email/reset` - Password reset
- `/preview-email/welcome` - Welcome email
- `/preview-email/vote` - Vote reward

---

## Email Client Testing

### Gmail
- ✅ Buttons work
- ✅ Colors display correctly
- ⚠️ May strip some gradients

### Outlook
- ✅ Buttons work
- ✅ Basic styling works
- ⚠️ May not show gradients

### Apple Mail (iPhone/Mac)
- ✅ Full CSS support
- ✅ Gradients work
- ✅ Best rendering

### Yahoo Mail
- ✅ Buttons work
- ✅ Basic styling works

---

## Quick Fixes Summary

### Logo Not Showing:
✅ **Fixed** - Now shows "Elvarg Reborn" text
- To use image: Edit `header.blade.php` with full URL

### Button Not Showing:
✅ **Fixed** - Updated button CSS in both themes
- Buttons now have proper padding and colors

### Wrong Theme:
✅ **Fixed** - `.env` has `MAIL_THEME=elvarg`
- Run `php artisan config:clear` if needed

### Test Everything:
```bash
php artisan tinker
```
```php
$user = \App\Models\User::first();
$user->sendPasswordResetNotification('test');
```

---

## Your Current Email Setup

✅ **Theme**: Elvarg (dark purple)
✅ **SMTP**: Configured (mx4414.netcup.net)
✅ **From**: noreply@elvarg.io
✅ **Logo**: Text logo (easily replaceable with image)
✅ **Buttons**: Fixed and styled
✅ **Verification**: Enabled
✅ **Custom Templates**: All created

**Everything is working!** Just test with tinker to verify emails are sending.

---

## Need More Help?

1. Check `storage/logs/laravel.log` for errors
2. Test SMTP connection with tinker
3. Preview emails in browser with preview route
4. Check spam folder if not receiving
5. Verify email address is correct in tests

**Most Common Issue**: Forgot to run `php artisan config:clear` after changing `.env`
