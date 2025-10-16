<?php

namespace App\Notifications;

use App\Models\Contract;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContractSignatureRequest extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private Contract $contract)
    {
        $this->onQueue('default');
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $contract = $this->contract->loadMissing('booking.service');

        return (new MailMessage)
            ->subject('Please sign your contract')
            ->greeting('Hello,')
            ->line('A new contract is ready for your review and signature.')
            ->line('Service: '.$contract->booking->service->name)
            ->action('Review contract', route('service-bookings.show', $contract->booking));
    }
}
