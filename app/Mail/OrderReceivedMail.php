<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Alerte interne envoyée au support à chaque nouvelle commande (en plus du tableau de bord). */
class OrderReceivedMail extends Mailable
{
    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->order->customer_email, $this->order->customer_name)],
            subject: 'Nouvelle commande '.$this->order->order_number.' — '.$this->order->money($this->order->total),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order-received');
    }
}
