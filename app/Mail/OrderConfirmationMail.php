<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Récapitulatif envoyé au client après sa commande. Ne contient volontairement aucune coordonnée bancaire. */
class OrderConfirmationMail extends Mailable
{
    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        $support = site('email');

        return new Envelope(
            replyTo: $support ? [new Address($support, config('app.name'))] : [],
            subject: __('Votre commande :number', ['number' => $this->order->order_number]),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order-confirmation');
    }
}
