<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

/** The password-reset email. It is sent during the customer's own request, so it is written in the language they are browsing in. */
class ResetPasswordNotification extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $minutes = (int) config('auth.passwords.' . config('auth.defaults.passwords') . '.expire');

        return (new MailMessage)
            ->subject(__('Reset your Donat Wawa password'))
            ->greeting(__('Hello, :name!', ['name' => $notifiable->name]))
            ->line(__('We received a request to reset the password for your Donat Wawa account.'))
            ->action(__('Reset Password'), $url)
            ->line(__('This link will expire in :count minutes.', ['count' => $minutes]))
            ->line(__('If you did not request this, you can safely ignore this email.'));
    }
}
