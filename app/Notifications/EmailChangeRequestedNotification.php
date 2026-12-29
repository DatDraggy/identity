<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

/**
 * Sent to the current address of an account when a change of the address was requested.
 */
class EmailChangeRequestedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $newEmail) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject(Lang::get('Your email address is being changed'))
            ->line(Lang::get('A change of the email address of your Eurofurence account to :email was requested.', ['email' => $this->newEmail]))
            ->line(Lang::get('The change takes effect once the new address has been confirmed.'))
            ->line(Lang::get('If this was not you, change your password now and contact us.'));
    }
}
