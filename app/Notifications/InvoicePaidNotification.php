<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvoicePaidNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private Invoice $invoice)
    {
        $this->onQueue('default');
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $invoice = $this->invoice->loadMissing('booking.service');

        return (new MailMessage)
            ->subject('Invoice marked as paid')
            ->line("Invoice {$invoice->number} for {$invoice->booking->service->name} has been marked as paid.")
            ->line('Status: '.$invoice->status)
            ->action('View booking', route('service-bookings.show', $invoice->booking));
    }
}
