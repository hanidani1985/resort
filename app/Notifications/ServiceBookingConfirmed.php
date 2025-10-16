<?php

namespace App\Notifications;

use App\Models\ServiceBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ServiceBookingConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private ServiceBooking $booking)
    {
        $this->onQueue('default');
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $booking = $this->booking->loadMissing(['service', 'voucher', 'contract']);

        $message = (new MailMessage)
            ->subject('Service booking confirmed')
            ->greeting('Hello,')
            ->line("Your booking for {$booking->service->name} is confirmed.")
            ->line('Total: '.number_format($booking->total_minor / 100, 2).' '.$booking->currency);

        if ($booking->voucher) {
            $message->line('Voucher code: '.$booking->voucher->code);
        }

        if ($booking->contract) {
            $message->line('Contract is available in the dashboard.');
        }

        $message->action('View booking', route('service-bookings.show', $booking));

        return $message;
    }
}
