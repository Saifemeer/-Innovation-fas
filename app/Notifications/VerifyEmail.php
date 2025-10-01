<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

class VerifyEmail extends BaseVerifyEmail
{
    /**
     * Get the verification notification mail message.
     */
    protected function buildMailMessage($url)
    {
        return (new MailMessage)
            ->subject('Verify your FAS INNOVATION account')
            ->greeting('Hello from FAS INNOVATION!') 
            ->line('Welcome to **FAS INNOVATION** 🚀. Please confirm your email by clicking the button below.')
            ->action('Verify Now', $url, ['color' => '#00C161']) 
            ->line('If you did not create an account, no further action is required.')
            ->salutation('Thanks, The FAS INNOVATION Team');
    }

    /**
     * Get the verification URL for the given notifiable.
     */
    protected function verificationUrl($notifiable)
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
