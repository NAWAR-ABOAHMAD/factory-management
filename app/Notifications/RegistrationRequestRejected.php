<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationRequestRejected extends Notification
{
    use Queueable;

    public function __construct(public string $factoryName, public string $reason) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Your factory registration was not approved'))
            ->line(__('The registration request for :factory was rejected.', ['factory' => $this->factoryName]))
            ->line($this->reason);
    }
}
