<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationRequestApproved extends Notification
{
    use Queueable;

    public function __construct(public string $factoryName) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Your factory registration was approved'))
            ->line(__('The registration request for :factory was approved.', ['factory' => $this->factoryName]))
            ->line(__('You can now sign in with the email and password you chose during registration.'))
            ->action(__('Login'), url('/login'));
    }
}
