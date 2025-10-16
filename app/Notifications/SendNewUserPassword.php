<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendNewUserPassword extends Notification
{
    use Queueable;

    protected $password;
    protected $user;

    public function __construct($password, $user)
    {
        $this->password = $password;
        $this->user = $user;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(config('app.name').' - Registration')
            ->greeting('Hello '.$this->user->name.'!')
            ->line('An administrator has registered you on the '.config('app.name').' website.')
            ->line('To log in, use your email address and the password below.')
            ->line('Your password: '.$this->password)
            ->line('You can log in using the button')
            ->action('Open website', route('login'))
            ->line('After logging in, you can change your password anytime by clicking on your name and email in the top left corner of the admin interface, where the password change option is available.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
