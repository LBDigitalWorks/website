<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class CustomResetPassword extends BaseResetPassword
{
    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ], false));

        return (new MailMessage)
            ->subject('Reset Your Elvarg Password')
            ->greeting('Hello, ' . $notifiable->name . '! 🔒')
            ->line('You are receiving this email because we received a password reset request for your Elvarg account.')
            ->line('Click the button below to reset your password:')
            ->action('Reset Password', $resetUrl)
            ->line('This password reset link will expire in **60 minutes**.')
            ->line('---')
            ->line('**Security Tips:**')
            ->line('🛡️ Never share your password with anyone')
            ->line('🔑 Use a unique password for your Elvarg account')
            ->line('✉️ Enable email verification for added security')
            ->line('📱 Be cautious of phishing attempts')
            ->line('---')
            ->line('If you did not request a password reset, no further action is required. Your password will remain unchanged.')
            ->salutation('Stay safe! The Elvarg Team');
    }
}
