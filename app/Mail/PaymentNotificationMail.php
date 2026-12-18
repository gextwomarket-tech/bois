<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public const EVENTS = [
        'payment_initiated',
        'payment_confirmed',
    ];

    public function __construct(
        public string $event,
        public array $details,
        public ?string $ipAddress = null,
    ) {}

    public function build(): static
    {
        return $this->subject('Notification de paiement')
            ->view('emails.payment-notification', [
                'event' => $this->event,
                'details' => $this->details,
                'ipAddress' => $this->ipAddress,
            ]);
    }
}
