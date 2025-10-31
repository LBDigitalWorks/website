<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

class CustomVerifyEmail extends BaseVerifyEmail
{
    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verify Your Elvarg Account')
            ->greeting('Welcome to Elvarg, ' . $notifiable->name . '! ⚔️')
            ->line('Thank you for joining **Elvarg Rebirth**! We\'re excited to have you join our community.')
            ->line('Before you can start your adventure, please verify your email address by clicking the button below:')
            ->action('Verify Email Address', $verificationUrl)
            ->line('---')
            ->line('**What\'s Next?**')
            ->line('✓ Download the game client')
            ->line('✓ Link your in-game characters')
            ->line('✓ Claim vote rewards and donations')
            ->line('✓ Join our community on Discord')
            ->line('---')
            ->line('This verification link will expire in **60 minutes**.')
            ->line('If you did not create an account, no further action is required.')
            ->salutation('See you in Gielinor!<br>The Elvarg Team');
    }

    /**
     * Get the verification URL for the given notifiable.
     */
    protected function verificationUrl($notifiable): string
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }
}
